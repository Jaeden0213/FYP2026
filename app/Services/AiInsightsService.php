<?php

namespace App\Services;

use App\Services\OpenAiClient;

class AiInsightsService
{
    /**
     * Generate AI insights based on mined analytics stats (NOT raw tasks).
     * Returns: ["insights" => ["...", "..."]]
     */
    public static function generateInsights(array $stats): array
    {
        // Keep stats small and clean (AI works better)
        $payload = [
            'name' => $stats['student_name'] ?? null,
            'datestudent_n_range' => $stats['range'] ?? null,
            'kpis' => $stats['kpis'] ?? null,
            'overdue' => $stats['overdue'] ?? null,
            'behaviour' => $stats['behaviour'] ?? null,
        ];
//to do do better analysis, separate into two sections: 1) performance (kpis, trends) 2) behaviour (daily/weekly summaries) 3) Solution based on my behaviour (eg if I procrastinate a lot, recommend using reminders more often)
$prompt = "
You are a supportive productivity coach inside a student productivity web application.

The system helps students manage their productivity using these features:
- Tasks and Subtasks (break big tasks into smaller steps)
- Reminders and Notifications (set due date alerts)
- Productivity Analytics Dashboard (track trends over time)
- Gamification Points and Progress Tracking (earn points for completing tasks)

TASK:
Generate ONE structured analysis for the student based ONLY on the analytics data provided.

Your response must contain THREE sections in this exact order:

**Performance:**
- State the completion rate and what it means in context (is 41% good or bad for a student?).
- If overdue tasks exist, mention the urgency and what happens if ignored.
- If points were earned this week, acknowledge it as a positive signal.
- Be specific — use the actual numbers from the data.

**Behaviour:**
- Identify ONE dominant pattern from the data (e.g. procrastinating, deadline-driven, consistent, improving).
- Explain WHY you identified this pattern using the numbers (e.g. \"3 out of 5 tasks were completed late, suggesting...\").
- If no tasks were completed this week, call it out directly as a warning sign.

**Recommendation:**
- Give ONE specific, actionable recommendation tailored to THIS student's pattern.
- Reference a specific app feature by name (e.g. \"Use the Reminders feature to set alerts 2 days before each due date\").
- Make it concrete — not generic advice like \"work harder\", but specific steps like \"Break your 7 overdue tasks into subtasks and complete 2 per day\".

FORMATTING RULES:
- Use this exact HTML format:
  <strong>Performance:</strong> [2-3 sentences]<br><br>
  <strong>Behaviour:</strong> [2-3 sentences]<br><br>
  <strong>Recommendation:</strong> [2-3 sentences]
- Do NOT use bullet points inside the sections.
- Do NOT mention AI, OpenAI, or any system internals.
- Do NOT invent numbers not present in the data.
- Do NOT give vague advice — every sentence must connect to the actual data.

TONE:
Direct, honest, and encouraging — like a mentor who has reviewed the student's actual work and is giving a real assessment, not empty praise.

OUTPUT:
Return ONLY valid JSON in this EXACT format with no extra text:
{
  \"insights\": [
    \"<strong>Performance:</strong> ...<br><br><strong>Behaviour:</strong> ...<br><br><strong>Recommendation:</strong> ...\"
  ]
}

ANALYTICS DATA:
" . json_encode($payload, JSON_PRETTY_PRINT);

        $response = OpenAiClient::ask($prompt);

        // Safety: if AI returns nothing, fallback to empty
        if (!is_array($response) || !isset($response['insights']) || !is_array($response['insights'])) {
            return ['insights' => []];
        }

        // Clean
        $insights = array_values(array_filter(array_map(fn($s) => trim((string)$s), $response['insights'])));
        $insights = array_slice($insights, 0, 6);

        return ['insights' => $insights];
    }
}