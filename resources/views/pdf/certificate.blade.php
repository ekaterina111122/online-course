<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Сертификат</title>
    <style>
        @page {
            size: landscape;
            margin: 0;
        }
        
        body {
            margin: 0;
            padding: 0;
            background: #d9c8f0;
            font-family: 'DejaVu Sans', 'DejaVu Sans', 'Segoe UI', Arial, sans-serif;
        }
        
        .certificate {
            width: 100%;
            height: auto;
            min-height: 100vh;
            padding: 40px;
            position: relative;
            background: linear-gradient(135deg, #e8d9ff 0%, #d6c4f0 50%, #cbb2e6 100%);
        }
        
        .content {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 50px;
            color: #1e1e1e;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #6b4c8a, #4a2c6a);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
            font-weight: bold;
        }
        
        h1 {
            color: #1a1a1a;
            font-size: 48px;
            margin: 0 0 10px;
            letter-spacing: 5px;
            font-weight: 800;
            font-family: 'DejaVu Sans', 'DejaVu Sans', sans-serif;
        }
        
        .subtitle {
            color: #2c2c2c;
            font-size: 18px;
            margin-bottom: 40px;
            border-bottom: 2px solid #5a3e6e;
            display: inline-block;
            padding-bottom: 10px;
        }
        
        .student-name {
            font-size: 48px;
            font-weight: bold;
            color: #2c1a3a;
            margin: 20px 0;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-family: 'DejaVu Sans', 'DejaVu Sans', sans-serif;
        }
        
        .course-name {
            font-size: 28px;
            color: #1f1f2e;
            margin: 20px 0;
            font-style: italic;
            font-weight: 600;
        }
        
        .description {
            color: #2b2b2b;
            font-size: 16px;
            margin: 30px 0;
            line-height: 1.6;
        }
        
        .footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            border-top: 1px solid #7c5f9e;
            padding-top: 30px;
        }
        
        .signature {
            text-align: center;
        }
        
        .signature-line {
            width: 200px;
            border-top: 1px solid #2c2c2c;
            margin: 10px auto;
        }
        
        .signature-name {
            font-weight: bold;
            color: #1e1e1e;
        }
        
        .signature-title {
            font-size: 12px;
            color: #333;
        }
        
        .date {
            text-align: left;
            color: #2c2c2c;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="certificate">
        
        <div class="content">
            <h1>СЕРТИФИКАТ</h1>
            <div class="subtitle">об успешном завершении курса</div>

            <div class="student-name">
                {{ $student->first_name }} {{ $student->last_name }}
            </div>
            
            <div class="description">
                успешно прошел(а) полный курс обучения
            </div>

            <div class="course-name">
                «{{ $course->title }}»
            </div>
            <div class="footer">
                <div class="date">
                    <strong>Дата выдачи:</strong><br>
                    {{ $date->format('d.m.Y') }}
                </div>
                
                <div class="signature">
                    <div class="signature-name">{{ $tutor->first_name }} {{ $tutor->last_name }}</div>
                    <div class="signature-title">Преподаватель</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>