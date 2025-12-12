<!DOCTYPE html>
<html>
<head>
    <title>Students List</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 50px auto;
            padding: 20px;
            background: #f7f9fb;
        }
        h1 {
            color: #1f2933;
            margin-bottom: 10px;
        }
        p.subhead {
            margin-top: 0;
            color: #52606d;
        }
        .card {
            background: #fff;
            border: 1px solid #e1e8ed;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.04);
            padding: 18px 22px;
        }
        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        li {
            background: #f4f7fb;
            margin: 10px 0;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #d1d5db;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }
        .accent-male { border-left-color: #2563eb; }
        .accent-female { border-left-color: #e11d48; }
        .accent-neutral { border-left-color: #d1d5db; }
        .meta {
            color: #52606d;
            font-size: 14px;
        }
        .pill {
            background: #e0e7ff;
            color: #1d4ed8;
            padding: 4px 10px;
            border-radius: 999px;
            font-weight: 600;
            font-size: 12px;
            white-space: nowrap;
        }
        .pill.blue { background: #e0e7ff; color: #1d4ed8; border: 1px solid #bfccff; }
        .pill.pink { background: #ffe4f0; color: #c0266d; border: 1px solid #ffc1df; }
        .pill.neutral { background: #e5e7eb; color: #374151; border: 1px solid #d1d5db; }
        .pill-row { display: flex; gap: 8px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Student Directory</h1>
        <p class="subhead">
            Showing {{ $students->count() }} record{{ $students->count() === 1 ? '' : 's' }}{{ $filteredStudentId ? ' for ID '.$filteredStudentId : '' }}.
        </p>

        @if($students->count() > 0)
            <ul>
            @foreach ($students as $student)
                @php
                    $genderValue = strtolower($student->gender ?? '');
                    $pillClass = $genderValue === 'female'
                        ? 'pink'
                        : ($genderValue === 'male' ? 'blue' : 'neutral');
                    $genderLabel = $genderValue ? ucfirst($genderValue) : 'N/A';
                    $accentClass = $genderValue === 'female'
                        ? 'accent-female'
                        : ($genderValue === 'male' ? 'accent-male' : 'accent-neutral');
                @endphp
                <li class="{{ $accentClass }}">
                    <div>
                        <strong>{{ $student->name }}</strong>
                        <div class="meta">
                            {{ $student->age }} years old · {{ $student->course }} · Year {{ $student->year_level }}
                        </div>
                    </div>
                    <div class="pill-row">
                        <span class="pill {{ $pillClass }}">Gender: {{ $genderLabel }}</span>
                        <span class="pill neutral">ID: {{ $student->id }}</span>
                    </div>
                </li>
            @endforeach
            </ul>
        @else
            <p>
                No student found{{ $filteredStudentId ? ' with ID '.$filteredStudentId : '' }}.
                Add some students to the database!
            </p>
        @endif
    </div>
</body>
</html>