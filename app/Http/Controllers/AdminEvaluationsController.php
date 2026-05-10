<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminEvaluationsController extends Controller
{
  public function index()
  {
    $hasEventId = Schema::hasColumn('evaluations', 'event_id');

    $query = DB::table('evaluations as eval')
      ->join('users as reviewer', 'reviewer.id', '=', 'eval.evaluator_id')
      ->leftJoin('papers as paper', 'paper.paper_id', '=', 'eval.paper_id')
      ->leftJoin('events as paper_event', 'paper_event.event_id', '=', 'paper.event_id');

    if ($hasEventId) {
      $query->leftJoin('events as direct_event', 'direct_event.event_id', '=', 'eval.event_id');
    }

    $eventNameExpr = $hasEventId
      ? "COALESCE(direct_event.event_name, paper_event.event_name, 'Unknown Event')"
      : "COALESCE(paper_event.event_name, 'Unknown Event')";

    $evaluations = $query
      ->selectRaw('eval.evaluation_id')
      ->selectRaw('eval.score')
      ->selectRaw('eval.comment')
      ->selectRaw('eval.evaluated_at')
      ->selectRaw("CONCAT(reviewer.firstname, ' ', reviewer.lastname) as reviewer_name")
      ->selectRaw($eventNameExpr . ' as event_name')
      ->orderByDesc('eval.evaluated_at')
      ->get()
      ->map(function ($row): array {
        $fullComment = trim((string) ($row->comment ?? ''));
        $preview = $fullComment === ''
          ? 'No comment provided.'
          : (mb_strlen($fullComment) > 120 ? mb_substr($fullComment, 0, 120) . '...' : $fullComment);

        $score = (float) $row->score;
        $scoreDisplay = fmod($score, 1.0) === 0.0
          ? (string) (int) $score
          : number_format($score, 1);

        return [
          'id' => (int) $row->evaluation_id,
          'reviewer_name' => trim((string) ($row->reviewer_name ?? 'Unknown Reviewer')),
          'avatar' => strtoupper(mb_substr(trim((string) ($row->reviewer_name ?? 'U')), 0, 1)),
          'date' => optional($row->evaluated_at)->format('Y-m-d')
            ?? date('Y-m-d', strtotime((string) $row->evaluated_at)),
          'score' => $scoreDisplay,
          'event_name' => strtoupper((string) ($row->event_name ?? 'Unknown Event')),
          'comment_preview' => $preview,
          'comment_full' => $fullComment,
        ];
      });

    return view('admin.evaluations', [
      'evaluations' => $evaluations,
    ]);
  }

  public function show(int $evaluationId): JsonResponse
  {
    $hasEventId = Schema::hasColumn('evaluations', 'event_id');

    $query = DB::table('evaluations as eval')
      ->leftJoin('papers as paper', 'paper.paper_id', '=', 'eval.paper_id')
      ->leftJoin('users as participant', 'participant.id', '=', 'paper.user_id')
      ->leftJoin('users as reviewer', 'reviewer.id', '=', 'eval.evaluator_id')
      ->leftJoin('events as paper_event', 'paper_event.event_id', '=', 'paper.event_id');

    if ($hasEventId) {
      $query->leftJoin('events as direct_event', 'direct_event.event_id', '=', 'eval.event_id');
    }

    $eventNameExpr = $hasEventId
      ? "COALESCE(direct_event.event_name, paper_event.event_name, 'Unknown Event')"
      : "COALESCE(paper_event.event_name, 'Unknown Event')";

    $evaluation = $query
      ->where('eval.evaluation_id', $evaluationId)
      ->selectRaw('eval.evaluation_id as id')
      ->selectRaw('eval.score')
      ->selectRaw('eval.comment')
      ->selectRaw('eval.evaluated_at')
      ->selectRaw('paper.paper_id')
      ->selectRaw('paper.title as paper_title')
      ->selectRaw('paper.status as paper_status')
      ->selectRaw("CONCAT(participant.firstname, ' ', participant.lastname) as participant_name")
      ->selectRaw('participant.email as participant_email')
      ->selectRaw('participant.role as participant_role')
      ->selectRaw("CONCAT(reviewer.firstname, ' ', reviewer.lastname) as reviewer_name")
      ->selectRaw('reviewer.role as reviewer_role')
      ->selectRaw($eventNameExpr . ' as event_name')
      ->selectRaw('COALESCE(direct_event.event_date, paper_event.event_date) as event_date')
      ->first();

    if ($evaluation === null) {
      return response()->json([
        'message' => 'Review not found.',
      ], 404);
    }

    $score = (float) $evaluation->score;
    $scoreDisplay = fmod($score, 1.0) === 0.0
      ? (string) (int) $score
      : number_format($score, 1);

    $comment = trim((string) ($evaluation->comment ?? ''));
    $eventDate = $evaluation->event_date
      ? date('F j, Y', strtotime((string) $evaluation->event_date))
      : '';
    $evaluatedAt = optional($evaluation->evaluated_at)->format('F j, Y h:i A')
      ?? date('F j, Y h:i A', strtotime((string) $evaluation->evaluated_at));

    return response()->json([
      'evaluation' => [
        'id' => (int) $evaluation->id,
        'event_name' => trim((string) ($evaluation->event_name ?? 'Unknown Event')),
        'event_date' => $eventDate,
        'participant_name' => trim((string) ($evaluation->participant_name ?? 'Unknown Participant')),
        'participant_email' => trim((string) ($evaluation->participant_email ?? '')),
        'participant_role' => trim((string) ($evaluation->participant_role ?? '')),
        'reviewer_name' => trim((string) ($evaluation->reviewer_name ?? 'Unknown Reviewer')),
        'reviewer_role' => trim((string) ($evaluation->reviewer_role ?? '')),
        'paper_title' => trim((string) ($evaluation->paper_title ?? '')),
        'paper_status' => trim((string) ($evaluation->paper_status ?? '')),
        'score' => $scoreDisplay,
        'score_raw' => $score,
        'evaluated_at' => $evaluatedAt,
        'comment' => $comment,
        'additional_answers' => [],
      ],
    ]);
  }
}
