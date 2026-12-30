<?php
namespace App\Http\Controllers;

use App\Models\Paper;
use App\Models\Question;
use App\Models\ClassModel;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaperController extends Controller
{
    public function index()
    {
        $schoolId = session('school_id');
        $papers = Paper::where('school_id', $schoolId)
            ->withCount('questions')
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('papers.index', compact('papers'));
    }

    public function create(Request $request)
    {
        $schoolId = session('school_id');
        $classes = ClassModel::where('school_id', $schoolId)->orderBy('sort_order')->get();
        $exams = Exam::where('school_id', $schoolId)->orderByDesc('created_at')->get();
        $subjects = Question::where('school_id', $schoolId)->select('subject')->distinct()->pluck('subject');

        // Load questions if class+subject selected
        $questions = collect();
        if ($request->filled('class_id') && $request->filled('subject')) {
            $query = Question::where('school_id', $schoolId)
                ->where('class_id', $request->class_id)
                ->where('subject', $request->subject);

            if ($request->filled('difficulty')) $query->where('difficulty', $request->difficulty);
            if ($request->filled('question_type')) $query->where('question_type', $request->question_type);
            if ($request->filled('chapter')) $query->where('chapter', 'ilike', "%{$request->chapter}%");

            $questions = $query->orderBy('question_type')->orderBy('difficulty')->get();
        }

        return view('papers.create', compact('classes', 'exams', 'subjects', 'questions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'class_id' => 'required|exists:classes,id',
            'subject' => 'required|string',
            'total_marks' => 'required|numeric|min:1',
            'duration_minutes' => 'required|integer|min:1',
            'question_ids' => 'required|array|min:1',
        ]);

        $schoolId = session('school_id');

        $paper = Paper::create([
            'school_id' => $schoolId,
            'exam_id' => $request->exam_id,
            'class_id' => $request->class_id,
            'subject' => $request->subject,
            'title' => $request->title,
            'total_marks' => $request->total_marks,
            'duration_minutes' => $request->duration_minutes,
            'instructions' => $request->instructions,
            'created_by' => auth()->id(),
        ]);

        foreach ($request->question_ids as $i => $qId) {
            $q = Question::find($qId);
            if ($q) {
                DB::table('paper_questions')->insert([
                    'paper_id' => $paper->id,
                    'question_id' => $qId,
                    'question_no' => $i + 1,
                    'marks' => $request->question_marks[$qId] ?? $q->marks,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return redirect()->route('papers.show', $paper)->with('success', 'Paper created!');
    }

    // ── AUTO GENERATE ──
    public function autoGenerate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'class_id' => 'required|exists:classes,id',
            'subject' => 'required|string',
            'total_marks' => 'required|numeric|min:1',
            'duration_minutes' => 'required|integer|min:1',
            'distribution' => 'required|array|min:1',
            'distribution.*.type' => 'required|in:mcq,short,long,fill_blank,true_false',
            'distribution.*.count' => 'required|integer|min:1',
            'distribution.*.marks_each' => 'required|numeric|min:0.5',
        ]);

        $schoolId = session('school_id');
        $paper = Paper::create([
            'school_id' => $schoolId,
            'exam_id' => $request->exam_id,
            'class_id' => $request->class_id,
            'subject' => $request->subject,
            'title' => $request->title,
            'total_marks' => $request->total_marks,
            'duration_minutes' => $request->duration_minutes,
            'instructions' => $request->instructions,
            'created_by' => auth()->id(),
        ]);

        $questionNo = 1;
        foreach ($request->distribution as $dist) {
            $questions = Question::where('school_id', $schoolId)
                ->where('class_id', $request->class_id)
                ->where('subject', $request->subject)
                ->where('question_type', $dist['type'])
                ->inRandomOrder()
                ->limit($dist['count'])
                ->get();

            foreach ($questions as $q) {
                DB::table('paper_questions')->insert([
                    'paper_id' => $paper->id,
                    'question_id' => $q->id,
                    'question_no' => $questionNo++,
                    'marks' => $dist['marks_each'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        return redirect()->route('papers.show', $paper)->with('success', 'Paper auto-generated!');
    }

    public function show(Paper $paper)
    {
        if ($paper->school_id != session('school_id')) abort(403);
        $paper->load('questions');
        $school = DB::table('schools')->where('id', session('school_id'))->first();
        return view('papers.show', compact('paper', 'school'));
    }

    public function destroy(Paper $paper)
    {
        if ($paper->school_id != session('school_id')) abort(403);
        $paper->delete();
        return redirect()->route('papers.index')->with('success', 'Paper deleted!');
    }
}
