<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            font-family: Georgia, serif;
            background: #fff;
        }

        .certificate-container {
            width: 100vw;
            height: 100vh;
            border: 30px solid rgb(26, 145, 196);
            padding: 40px;
            box-sizing: border-box;
            text-align: center;
        }

        .logo {
            color: rgb(26, 145, 196);
            font-size: 40px;
        }

        .title {
            font-size: 40px;
            color: rgb(26, 145, 196);
            margin: 20px 0;
        }

        .subtitle {
            font-size: 20px;
        }

        .student-name {
            font-size: 32px;
            font-style: italic;
            border-bottom: 2px solid black;
            margin: 20px auto;
            width: 60%;
        }

        .course-name {
            font-weight: bold;
            font-size: 22px;
        }

        .instructor-name {
            margin-top: 15px;
            font-size: 18px;
            font-style: italic;
            color: #1a91c4;
        }


        .date {
            margin-top: 30px;
            font-size: 14px;
            color: gray;
        }

        .qr-code {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="certificate-container">
    <!-- <div class="logo">NEXORA Academy</div> -->
    <div class="logo">
        <img src="https://res.cloudinary.com/dqf3h5hcs/image/upload/v1754147890/Logo_ey7fz3.png" alt="NEXORA Academy" style="width: 400px; height: 100px;">
    </div>
    <div class="title">
        Certificate of Completion
    </div>
    <div class="subtitle">
        This certificate is proudly presented to
    </div>
    <div class="student-name">
        {{ $student_name }}
    </div>
    <div>
        For successfully completing the course:<br><br>

        <span class="course-name">{{ $course_name }}</span>

        <div class="instructor-name">
            Under  supervision of the instructor <strong>{{ $teacher_name }}</strong>
        </div>


    </div>
    <div class="date">Issued on: {{ $date }}</div>
    <div class="qr-code">
        {!! QrCode::size(100)->generate($verification_url) !!}
        <p style="font-size: 10px; color: gray;">Scan to verify certificate</p>
    </div>
</div>
</body>
</html>
