@php
    $neededPrerequisites = [
        ['code' => 'REQ-SHS', 'label' => 'Senior High School Form 138 / Report Card'],
        ['code' => 'REQ-PSA', 'label' => 'PSA Birth Certificate'],
        ['code' => 'REQ-GM', 'label' => 'Certificate of Good Moral Character'],
        ['code' => 'REQ-EXAM', 'label' => 'Entrance Exam Passed'],
        ['code' => 'REQ-ID', 'label' => '2x2 ID Picture'],
        ['code' => 'REQ-MED', 'label' => 'Medical & Health Clearances: Basic physical exam, Chest X-ray, CBC, Urinalysis'],
        ['code' => 'REQ-TOR', 'label' => 'Transcript of Records / Honorable Dismissal (Transferee)'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Program</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 740px; margin: 24px auto; padding: 0 16px; color: #1f2937; }
        .field { margin-bottom: 14px; }
        label.block-label { display: block; font-weight: bold; margin-bottom: 6px; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; box-sizing: border-box; background: #fff; }
        .prereq-list { border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px; max-height: 260px; overflow-y: auto; }
        .prereq-item { display: flex; align-items: flex-start; gap: 8px; margin-bottom: 8px; }
        .error-box { background: #fee2e2; color: #991b1b; padding: 10px 14px; border-radius: 6px; margin-bottom: 14px; }
        .btn { padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; cursor: pointer; border: 1px solid #2563eb; background: #2563eb; color: #fff; }
        .btn-secondary { background: #fff; color: #1f2937; border-color: #cbd5e1; }
        .actions { display: flex; gap: 8px; margin-top: 16px; }
    </style>
</head>
<body>
    <h1>Add Program</h1>

    @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('courses.store') }}">
        @csrf

        <div class="field">
            <label for="course_code" class="block-label">Program Code</label>
            <input id="course_code" type="text" name="course_code" value="{{ old('course_code') }}" placeholder="e.g. BSCS or BSN" required>
        </div>

        <div class="field">
            <label for="title" class="block-label">Program Title</label>
            <input id="title" type="text" name="title" value="{{ old('title') }}" placeholder="e.g. Bachelor of Science in Computer Science" required>
        </div>

        <div class="field">
            <label for="college" class="block-label">College / Building</label>
            <select id="college" name="college" required>
                <option value="">-- Select College / Building --</option>
                @foreach ($colleges as $col)
                    <option value="{{ $col }}" @selected(old('college') === $col)>{{ $col }}</option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="max_slots" class="block-label">Max Slots</label>
            <input id="max_slots" type="number" name="max_slots" min="1" max="500" value="{{ old('max_slots', 30) }}" required>
        </div>

        <div class="field">
            <span class="block-label">Prerequisites Needed (Program Code & Requirement)</span>
            @php
                $selectedPrereqs = collect(old('prerequisite_ids', []))->map(fn ($val) => (string) $val)->all();
            @endphp
            <div class="prereq-list">
                @foreach ($neededPrerequisites as $req)
                    <label class="prereq-item">
                        <input
                            type="checkbox"
                            name="prerequisite_ids[]"
                            value="{{ $req['code'] }}"
                            @checked(in_array($req['code'], $selectedPrereqs, true))
                        >
                        <span><strong>{{ $req['code'] }}</strong> — {{ $req['label'] }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="actions">
            <button type="submit" class="btn">Save Program</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</body>
</html>