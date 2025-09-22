<!DOCTYPE html>
<html>
<head>
    <title>Submit Feedback</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f8fb; padding: 30px; }
        .card { max-width: 500px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);}
        textarea { width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #d1d5db; }
        button { padding: 10px 20px; background: #2563eb; color: #fff; border: none; border-radius: 6px; cursor: pointer; }
        .success { color: green; margin-bottom: 10px; }
        .error { color: red; margin-bottom: 10px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Submit Feedback</h2>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if($errors->any())
            <div class="error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('feedback.store') }}" method="POST">
            @csrf
            <textarea name="message" placeholder="Enter your feedback..." rows="5">{{ old('message') }}</textarea>
            <input type="hidden" name="page" value="{{ request()->path() }}">
            <div style="margin-top: 12px;">
                <button type="submit">Submit</button>
            </div>
        </form>
    </div>
</body>
</html>
