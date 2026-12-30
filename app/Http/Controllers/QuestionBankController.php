<?php
namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class QuestionBankController extends Controller
{
    public function index(Request $request)
    {
        $schoolId = session('school_id');
        $classes = ClassModel::where('school_id', $schoolId)->orderBy('sort_order')->get();

        $query = Question::where('school_id', $schoolId);

        if ($request->filled('class_id')) $query->where('class_id', $request->class_id);
        if ($request->filled('subject')) $query->where('subject', $request->subject);
        if ($request->filled('question_type')) $query->where('question_type', $request->question_type);
        if ($request->filled('difficulty')) $query->where('difficulty', $request->difficulty);
        if ($request->filled('chapter')) $query->where('chapter', 'ilike', "%{$request->chapter}%");
        if ($request->filled('search')) $query->where('question_text', 'ilike', "%{$request->search}%");

        $questions = $query->orderByDesc('created_at')->paginate(30);

        // Get unique subjects for filter
        $subjects = Question::where('school_id', $schoolId)->select('subject')->distinct()->pluck('subject');

        return view('questions.index', compact('questions', 'classes', 'subjects'));
    }

    public function create()
    {
        $schoolId = session('school_id');
        $classes = ClassModel::where('school_id', $schoolId)->orderBy('sort_order')->get();
        return view('questions.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject' => 'required|string|max:100',
            'question_text' => 'required|string',
            'question_type' => 'required|in:mcq,short,long,fill_blank,true_false',
            'marks' => 'required|numeric|min:0.5',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        // Duplicate check
        $exists = Question::where('school_id', session('school_id'))
            ->where('question_text', 'ilike', '%' . trim($request->question_text) . '%')
            ->exists();

        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'A similar question already exists!');
        }

        Question::create([
            'school_id' => session('school_id'),
            'class_id' => $request->class_id,
            'subject' => $request->subject,
            'chapter' => $request->chapter,
            'question_text' => $request->question_text,
            'question_type' => $request->question_type,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_answer' => $request->correct_answer,
            'marks' => $request->marks,
            'difficulty' => $request->difficulty,
            'taxonomy' => $request->taxonomy,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('questions.index')->with('success', 'Question added!');
    }

    public function edit(Question $question)
    {
        if ($question->school_id != session('school_id')) abort(403);
        $classes = ClassModel::where('school_id', session('school_id'))->orderBy('sort_order')->get();
        return view('questions.edit', compact('question', 'classes'));
    }

    public function update(Request $request, Question $question)
    {
        if ($question->school_id != session('school_id')) abort(403);

        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'subject' => 'required|string|max:100',
            'question_text' => 'required|string',
            'question_type' => 'required|in:mcq,short,long,fill_blank,true_false',
            'marks' => 'required|numeric|min:0.5',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        $question->update($request->only('class_id','subject','chapter','question_text','question_type','option_a','option_b','option_c','option_d','correct_answer','marks','difficulty','taxonomy'));
        return redirect()->route('questions.index')->with('success', 'Question updated!');
    }

    public function destroy(Question $question)
    {
        if ($question->school_id != session('school_id')) abort(403);
        $question->delete();
        return redirect()->route('questions.index')->with('success', 'Question deleted!');
    }

    // ── CSV IMPORT ──
    public function importForm()
    {
        $classes = ClassModel::where('school_id', session('school_id'))->orderBy('sort_order')->get();
        return view('questions.import', compact('classes'));
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt',
            'class_id' => 'required|exists:classes,id',
            'subject' => 'required|string',
        ]);

        $schoolId = session('school_id');
        $file = fopen($request->file('file')->getPathname(), 'r');
        $header = fgetcsv($file); // skip header
        $count = 0;

        while ($row = fgetcsv($file)) {
            if (count($row) < 3) continue;

            Question::create([
                'school_id' => $schoolId,
                'class_id' => $request->class_id,
                'subject' => $request->subject,
                'chapter' => $row[0] ?? null,
                'question_text' => $row[1],
                'question_type' => $row[2] ?? 'short',
                'option_a' => $row[3] ?? null,
                'option_b' => $row[4] ?? null,
                'option_c' => $row[5] ?? null,
                'option_d' => $row[6] ?? null,
                'correct_answer' => $row[7] ?? null,
                'marks' => $row[8] ?? 1,
                'difficulty' => $row[9] ?? 'medium',
                'taxonomy' => $row[10] ?? null,
                'created_by' => auth()->id(),
            ]);
            $count++;
        }
        fclose($file);

        return redirect()->route('questions.index')->with('success', "{$count} questions imported!");
    }
}
