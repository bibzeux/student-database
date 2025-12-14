<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List - Listahan ng mga Estudyante</title>
    <style>
        body {
            font-family: Arial;
            background: #eaeaea;
            padding: 5px;
        }

        .container {
            width: 100%;
            margin: 0;
        }

        .header {
            background: #ffffff;
            padding: 8px;
            border: 1px solid #ccc;
            margin-bottom: 10px;
            text-align: center;
        }

        .header h1 {
            font-size: 20px;
            color: blue;
            margin: 2px;
        }

        .header p {
            font-size: 12px;
            color: #444;
            margin: 0;
        }

        .stats-bar {
            background: #fff;
            border: 1px solid #bbb;
            padding: 6px;
            margin-bottom: 10px;
            font-size: 13px;
        }

        .student-grid {
            display: block;
        }

        .student-card {
            background: white;
            border: 1px solid #999;
            padding: 8px;
            margin-bottom: 8px;
        }

        .student-header {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #ddd;
            margin-bottom: 5px;
            padding-bottom: 3px;
        }

        .student-avatar {
            width: 35px;
            height: 35px;
            background: #777;
            color: white;
            text-align: center;
            line-height: 35px;
            font-size: 14px;
            margin-right: 6px;
        }

        .student-name {
            font-size: 14px;
            font-weight: bold;
        }

        .info-row {
            font-size: 12px;
            margin: 2px 0;
        }

        .info-label {
            font-weight: bold;
            display: inline;
        }

        .info-value {
            display: inline;
            margin-left: 3px;
        }

        .badge {
            background: #ccc;
            padding: 2px 5px;
            font-size: 11px;
            border: 1px solid #999;
        }

        .no-students {
            background: white;
            border: 1px solid #aaa;
            padding: 15px;
            text-align: center;
            font-size: 13px;
        }

        .error-message {
            background: #ffcccc;
            color: #900;
            padding: 8px;
            border: 1px solid red;
            margin-bottom: 10px;
            font-size: 13px;
        }
    </style>
</head>
<body>
<div class="container">
    <!--Header-->
    <div class="header">
        <h1>📚 Student Information System</h1>
        <p>Student List</p>
    </div>

    @if(isset($error))
    <div class="error-message">
        ⚠️ {{ $error }}
    </div>
    @endif

    @if(count($users) > 0)
    <div class="stats-bar">
        <h3>📊 Total Students: {{ count($users) }}</h3>
    </div>
    @endif

    {{-- @foreach --}}
    @if(count($users) > 0)
    <div class="student-grid">

        @foreach($users as $user)
        <div class="student-card">

            <div class="student-header">
                <div class="student-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="student-name">
                    {{ $user->name }}
                </div>
            </div>

            {{-- Student Information --}}
            <div class="info-row">
                <span class="info-icon">🆔</span>
                <span class="info-label">Student ID:</span>
                <span class="info-value">{{ $user->id }}</span>
            </div>

            <div class="info-row">
                <span class="info-icon">📧</span>
                <span class="info-label">Email:</span>
                <span class="info-value">{{ $user->email }}</span>
            </div>

            <div class="info-row">
                <span class="info-icon">🎂</span>
                <span class="info-label">Age:</span>
                <span class="info-value">{{ $user->age }} years old</span>
            </div>

            <div class="info-row">
                <span class="info-icon">🎓</span>
                <span class="info-label">Course:</span>
                <span class="info-value">
                                <span class="badge">{{ $user->course }}</span>
                            </span>
            </div>

            <div class="info-row">
                <span class="info-icon">📅</span>
                <span class="info-label">Enrolled:</span>
                <span class="info-value">
                                {{ $user->created_at->format('F d, Y') }}
                            </span>
            </div>
        </div>
        @endforeach

    </div>

    @else
    <div class="no-students">
        <div class="emoji">😔</div>
        <h2>Walang Estudyante</h2>
        <p>No students found in the database.</p>
        <p style="margin-top: 15px; color: #999;">
            Run the seeder to add sample students:<br>
            <code style="background: #f5f5f5; padding: 5px 10px; border-radius: 5px; display: inline-block; margin-top: 10px;">
                php artisan db:seed --class=StudentSeeder
            </code>
        </p>
    </div>
    @endif
</div>
</body>
</html>
