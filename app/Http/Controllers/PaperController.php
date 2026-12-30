<?php
namespace App\Http\Controllers;

use App\Models\Paper;
use App\Models\Question;
use App\Models\ClassModel;
use App\Models\Exam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
use PhpOffice\PhpWord\SimpleType\Jc;
use PhpOffice\PhpWord\Style\Font;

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

    public function download(Paper $paper, Request $request)
    {
        if ($paper->school_id != session('school_id')) abort(403);
        $paper->load('questions');
        $school = DB::table('schools')->where('id', session('school_id'))->first();
        $includeAnswerKey = $request->boolean('answer_key');

        $phpWord = new PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(11);

        // Page setup
        $section = $phpWord->addSection([
            'marginTop' => 600, 'marginBottom' => 600,
            'marginLeft' => 900, 'marginRight' => 900,
        ]);

        // School header
        $section->addText(
            $school->name ?? 'School',
            ['bold' => true, 'size' => 16, 'color' => '1a365d'],
            ['alignment' => Jc::CENTER]
        );
        if (!empty($school->city)) {
            $section->addText(
                $school->city . (!empty($school->address) ? ', ' . $school->address : ''),
                ['size' => 9, 'color' => '64748b'],
                ['alignment' => Jc::CENTER]
            );
        }

        // Paper title
        $section->addText(
            $paper->title,
            ['bold' => true, 'size' => 14, 'color' => 'dc2626'],
            ['alignment' => Jc::CENTER, 'spaceBefore' => 200]
        );

        // Info line
        $section->addText(
            "Subject: {$paper->subject}    |    Total Marks: {$paper->total_marks}    |    Time: {$paper->duration_minutes} min",
            ['size' => 9, 'color' => '475569'],
            ['alignment' => Jc::CENTER, 'spaceBefore' => 100]
        );

        // Separator
        $section->addText('', [], ['borderBottomSize' => 6, 'borderBottomColor' => '1a365d', 'spaceBefore' => 100]);

        // Instructions
        if ($paper->instructions) {
            $section->addText(
                "Instructions: " . $paper->instructions,
                ['size' => 9, 'italic' => true, 'color' => '475569'],
                ['spaceBefore' => 100, 'spaceAfter' => 100]
            );
        }

        // Student info blanks
        $table = $section->addTable(['borderSize' => 0]);
        $table->addRow();
        $table->addCell(5000)->addText('Name: ___________________________', ['size' => 10]);
        $table->addCell(5000)->addText('Roll No: _________ Class: _______', ['size' => 10]);
        $section->addTextBreak(1);

        // Questions grouped by type
        $currentType = '';
        foreach ($paper->questions as $q) {
            if ($q->question_type != $currentType) {
                $currentType = $q->question_type;
                $section->addText(
                    strtoupper(str_replace('_', ' ', $currentType)),
                    ['bold' => true, 'size' => 11, 'color' => '1a365d'],
                    ['spaceBefore' => 200, 'spaceAfter' => 50, 'borderBottomSize' => 1, 'borderBottomColor' => 'e2e8f0']
                );
            }

            // Question text with marks
            $textRun = $section->addTextRun(['spaceBefore' => 100, 'spaceAfter' => 50]);
            $textRun->addText("Q{$q->pivot->question_no}. ", ['bold' => true, 'size' => 11]);
            $textRun->addText($q->question_text . "  ", ['size' => 11]);
            $textRun->addText("[{$q->pivot->marks} marks]", ['size' => 8, 'color' => '94a3b8']);

            // MCQ options
            if ($q->question_type == 'mcq') {
                $optTable = $section->addTable(['borderSize' => 0, 'indent' => ['size' => 400, 'type' => 'dxa']]);
                $optTable->addRow();
                $optTable->addCell(4500)->addText("(a) {$q->option_a}", ['size' => 10]);
                $optTable->addCell(4500)->addText("(b) {$q->option_b}", ['size' => 10]);
                $optTable->addRow();
                $optTable->addCell(4500)->addText("(c) {$q->option_c}", ['size' => 10]);
                $optTable->addCell(4500)->addText("(d) {$q->option_d}", ['size' => 10]);
            }

            if ($q->question_type == 'true_false') {
                $section->addText('    ( True / False )', ['size' => 10], ['indentation' => ['left' => 400]]);
            }

            if ($q->question_type == 'fill_blank') {
                $section->addText('    Answer: ___________________', ['size' => 10], ['indentation' => ['left' => 400]]);
            }

            if (in_array($q->question_type, ['short', 'long'])) {
                $lines = $q->question_type == 'long' ? 6 : 3;
                for ($i = 0; $i < $lines; $i++) {
                    $section->addText(
                        '_______________________________________________________________',
                        ['size' => 10, 'color' => 'cbd5e1'],
                        ['indentation' => ['left' => 400], 'spaceBefore' => 50]
                    );
                }
            }
        }

        // Answer Key (optional)
        if ($includeAnswerKey) {
            $section->addPageBreak();
            $section->addText(
                'ANSWER KEY',
                ['bold' => true, 'size' => 14, 'color' => '1a365d'],
                ['alignment' => Jc::CENTER, 'spaceAfter' => 200]
            );

            $akTable = $section->addTable([
                'borderSize' => 6, 'borderColor' => 'e2e8f0',
                'cellMargin' => 50, 'width' => 100 * 50,
            ]);

            // Header row
            $akTable->addRow();
            $headerStyle = ['bold' => true, 'size' => 10];
            $headerBg = ['bgColor' => 'f1f5f9', 'valign' => 'center'];
            $akTable->addCell(1000, $headerBg)->addText('Q No', $headerStyle, ['alignment' => Jc::CENTER]);
            $akTable->addCell(2000, $headerBg)->addText('Type', $headerStyle, ['alignment' => Jc::CENTER]);
            $akTable->addCell(5000, $headerBg)->addText('Answer', $headerStyle, ['alignment' => Jc::CENTER]);
            $akTable->addCell(1500, $headerBg)->addText('Marks', $headerStyle, ['alignment' => Jc::CENTER]);

            foreach ($paper->questions as $q) {
                $akTable->addRow();
                $akTable->addCell(1000)->addText($q->pivot->question_no, ['size' => 10], ['alignment' => Jc::CENTER]);
                $akTable->addCell(2000)->addText(strtoupper(str_replace('_', ' ', $q->question_type)), ['size' => 10]);
                $akTable->addCell(5000)->addText($q->correct_answer ?? '-', ['bold' => true, 'size' => 10]);
                $akTable->addCell(1500)->addText($q->pivot->marks, ['size' => 10], ['alignment' => Jc::CENTER]);
            }
        }

        // Save and download
        $fileName = str_replace(' ', '_', $paper->title) . '.docx';
        $tempPath = storage_path('app/' . $fileName);
        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tempPath);

        return response()->download($tempPath, $fileName)->deleteFileAfterSend(true);
    }

    public function destroy(Paper $paper)
    {
        if ($paper->school_id != session('school_id')) abort(403);
        $paper->delete();
        return redirect()->route('papers.index')->with('success', 'Paper deleted!');
    }
}
