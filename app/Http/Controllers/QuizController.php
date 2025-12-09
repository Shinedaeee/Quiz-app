<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Question;

class QuizController extends Controller
{
    public function home()
    {
        $quizzes = Quiz::all();  // MUSI zwracać quizy
        return view('home', compact('quizzes'));
    }

    public function index()
    {
        $quizzes = Quiz::all();
        return view('quizzes.index', compact('quizzes'));
    }

    public function show(Quiz $quiz)
    {
        $quiz->load('questions');
        return view('quizzes.show', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz)
{
    // Reguły walidacji
    $rules = [];
    $messages = [];

    foreach ($quiz->questions as $question) {

        // reguły walidacji
        $rules["answers.{$question->id}"] = 'required|string|min:2|max:25';

        $messages["answers.{$question->id}.required"] = 'To pytanie wymaga odpowiedzi.';
        $messages["answers.{$question->id}.min"] = 'Odpowiedź musi mieć przynajmniej 2 znaki.';
        $messages["answers.{$question->id}.max"] = 'Odpowiedź musi mieć mniej niż 25 znaków.';
    }

    $validatedData = $request->validate($rules, $messages);

    // liczenie poprawnych odpowiedzi
    $correct = 0;

    foreach ($quiz->questions as $question) {
        $userAnswer = strtolower(trim($validatedData['answers'][$question->id]));
        $correctAnswer = strtolower(trim($question->correct_answer));

        if ($userAnswer === $correctAnswer) {
            $correct++;
        }
    }

    return redirect()->route('results.show', [
        'quiz' => $quiz->id,
        'score' => $correct
    ]);
}

}
