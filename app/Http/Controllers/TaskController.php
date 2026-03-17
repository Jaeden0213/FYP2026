<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Services\GamificationService;
use App\Http\Controllers\AiTaskController;
use Illuminate\Support\Facades\Mail;
use App\Mail\TaskStatusMail;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{


    


   

public function index(Request $request)
{
    $start = microtime(true);
    $userId = auth()->id();
    
    // Get query parameters from the form in blade, also in the url u can see, i think these are default, if havent runform
    //http://127.0.0.1:8000/tasks?date=2026-01-12&sort=created_at&status=&group_by=priority
    $date = $request->query('date', Carbon::today()->toDateString());
    $sort = $request->query('sort', 'created_at');
    $statusFilter = $request->query('status'); // thats why here no default for filter, as all status is not a enum of status
    $groupBy = $request->query('group_by', 'priority');
    $search = $request->query('search');

    // Base query: tasks for this user and selected date
    $query = Task::with('subtasks')->where('user_id', $userId)
                 ->whereDate('due_date', $date);

    // Filter by status
    if ($statusFilter) { //if not null, run this
        $query->where('status', $statusFilter);
    }

     // Search by title
    if ($search) {
        $query->where('title', 'like', "%{$search}%");
    }

    // Sort
    switch ($sort) {
        case 'priority':
            $query->orderByRaw("FIELD(priority,'high','medium','low')");
            break;
        case 'due_date':
            $query->orderBy('due_date', 'asc');
            break;
        case 'status':
            $query->orderBy('status', 'asc');
            break;
        default:
            $query->orderBy('created_at','asc');
            break;
    }

    $tasks = $query->get();

    // Dynamic grouping
   
    if ($groupBy === 'priority' || $groupBy === 'status' || $groupBy === 'category') {
        $tasksGrouped = $tasks->groupBy($groupBy);
    } elseif ($groupBy === 'due_date') {
        $tasksGrouped = $tasks->groupBy(function($task){
            return \Carbon\Carbon::parse($task->due_date)->toDateString();
        });
    } else {
        $tasksGrouped = $tasks->groupBy('priority'); // fallback
    }


    return view('home', compact('tasksGrouped', 'groupBy', 'date', 'sort', 'statusFilter'));
}


public function calendar(Request $request)
{
    // Get all tasks for the calendar (or apply filters if needed)
    $tasks = Task::with('subtasks')
    ->where('user_id', auth()->id())
        ->when($request->date, function ($query, $date) {
            // Filter by selected date if provided
            return $query->whereDate('due_date', $date);
        })
        ->when($request->status, function ($query, $status) {
            // Filter by status if provided
            return $query->where('status', $status);
        })
        ->when($request->search, function ($query, $search) {
            // Search in title and description
            return $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        })
        ->orderBy('due_date', 'asc')
        ->get();

    // Pass the selected date (default to today)
    $date = $request->date ?? now()->format('Y-m-d');

    return view('calandar', compact('tasks', 'date'));
}

   public function tasksByCategory(){
    $userId = auth()->id();
    $tasksByCategory = Task::where('user_id', $userId)
    ->orderByRaw("FIELD(category, 'chores','exercise','study','assignment')")
    ->get()->groupBy('category');

    return view('', compact('$taskByCategory'));


   }

  
    // create new task
   public function store(Request $request, \App\Services\AiTaskService $aiService)
{

             

    $validated = $request->validate([ // ->all();
        'title' => 'required|string|max:255', //key == name in form
        'description' => 'nullable|string',
        'priority' => 'required|in:low,medium,high',
        'category' => 'required|in:chores,exercise,study,assignment',
        'status' => 'required|in:pending,in_progress,completed',
        'assignee' => 'nullable|string|max:255',
        'due_date' => 'nullable|date',
        'points' => 'nullable|integer|min:0',
        'start_time' => 'nullable', // Ensure these are validated
        'end_time' => 'nullable',
    ]);

    $userId = auth()->id();
    $date = $request->due_date;
    $start = $request->start_time;
    $end = $request->end_time;

    // --- OVERLAP CHECK ---
    $overlap = \App\Models\Task::where('user_id', $userId)
        ->whereDate('due_date', $date)
        ->where(function ($query) use ($start, $end) {
            $query->where(function ($q) use ($start, $end) {
                // Logic: New Start < Existing End AND New End > Existing Start
                $q->where('start_time', '<', $end)
                  ->where('end_time', '>', $start);
            });
        })->exists();

    if ($overlap) {
        return back()
            ->withInput()
            ->withErrors(['start_time' => 'This time slot overlaps with another task on your schedule!']);
    }
    // --- END OVERLAP CHECK ---

    // --- START NEW DATE CHECK ---
    if ($request->filled('due_date')) {
        $today = now()->startOfDay();
        $selectedDate = \Carbon\Carbon::parse($request->due_date)->startOfDay();

        if ($selectedDate->lt($today)) {
            return back()
                ->withInput() // Keep the user's data in the form
                ->withErrors(['due_date' => 'You cannot add a task for a past date!']);
        }
    }
    // --- END NEW DATE CHECK ---

    $validated['user_id'] = auth()->id();

    //call ai
      $AIGeneratedPoints = $aiService->generateTaskPointsViaAI($request);
    

    //and points 

    $validated['points'] = $AIGeneratedPoints;


    
    Task::create($validated);



    //return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    return back()->with('success', 'Task created successfully!');
}



public function rollover(Task $task)
{
    if ($task->user_id !== auth()->id()) {
        abort(403);
    }

    DB::transaction(function () use ($task) {
        // 1. Create the new version for today
        $newTask = $task->replicate();
        $newTask->due_date = now()->toDateString();
        $newTask->status = 'pending';
        $newTask->save();

        // 2. Move the incomplete subtasks to the new task
        // We update the task_id directly rather than replicating 
        // because the old task is being deleted anyway!
        $task->subtasks()->where('status', '!=', 'completed')
             ->update(['task_id' => $newTask->id]);

        // 3. Goodbye, yesterday!
        $task->delete();
    });

    return back()->with('success', 'Task teleported to today!');
}

    // Update task
    public function update(Request $request, $id, GamificationService $gamification)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|in:chores,exercise,study,assignment',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:pending,in_progress,completed',
            'assignee' => 'nullable|string|max:255',
            'due_date' => 'nullable|date',
            'points' => 'nullable|integer|min:0',
            'start_time' => 'nullable', // Ensure these are validated
            'end_time' => 'nullable',
        ]);

        $task = Task::findOrFail($id);
        $oldStatus = $task->status;
            
       // if task is comepleted, make all sub task comepleted too
    if ($oldStatus !== 'completed' && $validated['status'] === 'completed') {
        
        // Find all subtasks belonging to this task and mark them as completed
        $task->subtasks()->update(['status' => 'completed']);

        
        // Optional: Trigger gamification points here if needed
        // need to update so the completed subtasks can get points too
    }

    // Get all its subtasks
    $subtasks = $task->subtasks;

    // 
    $allFinished = $subtasks->every(function ($subtask) { //every() returns true only when everyone meets criteria 
        return $subtask->status === 'completed'; // criteria
    });

    // 
    if ($allFinished) {
        $task->update(['status' => 'completed']);
    }
            $task->update($validated); // no need user_id? no need ah jordon bcos we r just changing the tasks using task id. ok
                // In-app notification ONLY when status changes to completed //try async
            if ($oldStatus !== 'completed' && $task->status === 'completed') {
                Notification::create([
                    'message' => 'Task completed: ' . $task->title,
                    'notification_type' => 'task_completed',
                    'sent_status' => false,
                    'scheduled_time' => null,
                    'user_id' => $task->user_id,
                    'task_id' => $task->id,
                ]);
            }
            //  Send email ONLY when status changes to completed
            if ($oldStatus !== 'completed' && $task->status === 'completed') {

                $user = User::find($task->user_id);

                if ($user && $user->email) {
                    Mail::to($user->email)->queue(
                        new TaskStatusMail(
                            $task,
                            'Task Completed: ' . $task->title,
                            'Great job! You have successfully completed this task.'
                        )
                    );
                }

            \App\Jobs\AwardTaskCompletion::dispatch($task->user_id, $task->id);
            \Log::info('TASK POINTS AFTER UPDATE', ['points' => $task->fresh()->points]);
        }

        //return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
        return back()->with('success', 'Task updated successfully!');
    }


    // Delete task
    public function destroy($id)
    {
        $task = Task::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($task->status === 'completed') {
            \App\Models\Point::where('task_id', $task->id)
                ->where('source_type', 'task_completion')
                ->delete();
        }

        $task->delete();

        return back()->with('success', 'Task deleted successfully!');
    }
    
    

}
