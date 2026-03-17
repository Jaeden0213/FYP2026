<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <div class="bg-white shadow rounded-lg p-6">
                <h1 class="text-2xl font-bold text-gray-900 mb-6">Edit Achievement</h1>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @php
                    $metricKey = old('metric_key', optional($achievement->tiers->first())->metric_key);
                    $tiers = $achievement->tiers->sortBy('tier_order')->values();
                @endphp

                <form method="POST" action="{{ route('admin.achievements.update', $achievement->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Code</label>
                        <input type="text" name="code" value="{{ old('code', $achievement->code) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                        <input type="text" name="name" value="{{ old('name', $achievement->name) }}"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea name="description" rows="3"
                                  class="w-full border border-gray-300 rounded-lg px-3 py-2">{{ old('description', $achievement->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Metric Key</label>
                        <select name="metric_key" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            <option value="">-- Select Metric --</option>
                            <option value="tasks_completed_total" {{ $metricKey == 'tasks_completed_total' ? 'selected' : '' }}>Tasks Completed Total</option>
                            <option value="tasks_completed_study" {{ $metricKey == 'tasks_completed_study' ? 'selected' : '' }}>Tasks Completed Study</option>
                            <option value="tasks_completed_chores" {{ $metricKey == 'tasks_completed_chores' ? 'selected' : '' }}>Tasks Completed Chores</option>
                            <option value="tasks_completed_assignment" {{ $metricKey == 'tasks_completed_assignment' ? 'selected' : '' }}>Tasks Completed Assignment</option>
                            <option value="tasks_completed_exercise" {{ $metricKey == 'tasks_completed_exercise' ? 'selected' : '' }}>Tasks Completed Exercise</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_active" value="1"
                                   {{ old('is_active', $achievement->is_active) ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-indigo-600 shadow-sm">
                            <span class="ml-2 text-sm text-gray-700">Active</span>
                        </label>
                    </div>

                    @foreach($tiers as $index => $tier)
                        <div class="border border-gray-200 rounded-lg p-4 mb-4 bg-gray-50">
                            <h3 class="font-semibold mb-3 capitalize">{{ $tier->tier }} Tier</h3>

                            <input type="hidden" name="tiers[{{ $index }}][tier]" value="{{ $tier->tier }}">

                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Target Value</label>
                                <input type="number"
                                       name="tiers[{{ $index }}][target_value]"
                                       value="{{ old("tiers.$index.target_value", $tier->target_value) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            </div>

                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Reward Points</label>
                                <input type="number"
                                       name="tiers[{{ $index }}][reward_points]"
                                       value="{{ old("tiers.$index.reward_points", $tier->reward_points) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Reward Title</label>
                                <input type="text"
                                       name="tiers[{{ $index }}][reward_title]"
                                       value="{{ old("tiers.$index.reward_title", $tier->reward_title) }}"
                                       class="w-full border border-gray-300 rounded-lg px-3 py-2">
                            </div>
                        </div>
                    @endforeach

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.achievements.index') }}"
                           class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">
                            Cancel
                        </a>

                        <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
                            Update Achievement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>