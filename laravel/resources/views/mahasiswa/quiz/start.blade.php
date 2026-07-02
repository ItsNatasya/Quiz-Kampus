@extends('layouts.mahasiswa')

@section('content')

<div class="flex justify-between items-start mb-6">

```
<h2 class="text-3xl font-bold">
    {{ $exam->title }}
</h2>

<div class="space-y-2">

    <div
        class="bg-red-100 text-red-600 px-4 py-2 rounded font-bold text-xl">

        ⏰ <span id="timer"></span>

    </div>

    <div
        class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded font-bold">

        ⚠️ Peringatan:
        <span id="warningCount">0</span>

    </div>

</div>
```

</div>

<form
    id="quizForm"
    action="{{ route('quiz.submit', $exam->id) }}"
    method="POST">

```
@csrf

<input
    type="hidden"
    name="tab_switches"
    id="tab_switches"
    value="0">

@foreach($questions as $question)

<div class="bg-white p-6 rounded-xl shadow mb-4">

    <h4 class="font-bold mb-3">
        {{ $loop->iteration }}.
        {{ $question->question_text }}
    </h4>

    <label class="block mb-2">
        <input
            type="radio"
            name="question_{{ $question->id }}"
            value="A">

        A. {{ $question->option_a }}
    </label>

    <label class="block mb-2">
        <input
            type="radio"
            name="question_{{ $question->id }}"
            value="B">

        B. {{ $question->option_b }}
    </label>

    <label class="block mb-2">
        <input
            type="radio"
            name="question_{{ $question->id }}"
            value="C">

        C. {{ $question->option_c }}
    </label>

    <label class="block mb-2">
        <input
            type="radio"
            name="question_{{ $question->id }}"
            value="D">

        D. {{ $question->option_d }}
    </label>

</div>

@endforeach

<button
    type="submit"
    class="bg-green-600 text-white px-5 py-3 rounded hover:bg-green-700">

    Submit Ujian

</button>
```

</form>

<script>

let duration = {{ $exam->duration }} * 60;

function updateTimer()
{
    let minutes = Math.floor(duration / 60);
    let seconds = duration % 60;

    document.getElementById('timer').innerHTML =
        String(minutes).padStart(2,'0')
        + ':'
        + String(seconds).padStart(2,'0');

    if(duration <= 0)
    {
        alert('Waktu habis! Ujian akan dikumpulkan.');

        document.getElementById('quizForm').submit();
    }

    duration--;
}

updateTimer();

setInterval(updateTimer, 1000);


// ==========================
// DETEKSI PINDAH TAB
// ==========================

let warningCount = 0;

document.addEventListener(
    "visibilitychange",
    function ()
    {
        if (document.hidden)
        {
            warningCount++;

            document.getElementById(
                "warningCount"
            ).innerHTML = warningCount;

            document.getElementById(
                "tab_switches"
            ).value = warningCount;

            alert(
                "Jangan berpindah tab saat ujian!"
            );

            if (warningCount >= 3)
            {
                alert(
                    "Terlalu banyak berpindah tab. Ujian akan dikumpulkan."
                );

                document
                    .getElementById(
                        "quizForm"
                    )
                    .submit();
            }
        }
    }
);

</script>

@endsection
