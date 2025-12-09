@extends('layouts.app')

@section('content')
<div class="text-center mb-6">
    <h1 class="text-3xl font-bold">Witamy na stronie! Wybierz quiz:</h1>
</div>

<div class="grid grid-cols-2 gap-4">
    @foreach($quizzes as $quiz)
        <a href="{{ route('quizzes.show', $quiz->id) }}"
           class="block p-4 bg-white shadow rounded hover:bg-blue-100">
            <h2 class="text-xl font-semibold">{{ $quiz->title }}</h2>
            <p class="text-gray-600">{{ $quiz->category }}</p>
        </a>
    @endforeach
</div>
@endsection
