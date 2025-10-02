<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>📌 Profil Pegawai 📌</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #f0f4ff, #e6ecff);
            font-family: 'Poppins', sans-serif;
        }

        .profile-card {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .profile-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.15);
        }

        .profile-header {
            background: linear-gradient(135deg, #4f46e5, #3b82f6, #06b6d4);
            padding: 50px 20px 70px;
            text-align: center;
            color: #fff;
            position: relative;
        }

        .profile-header h2 {
            font-weight: 700;
            margin: 0;
            font-size: 1.8rem;
            letter-spacing: 1px;
        }

        .profile-img {
            width: 160px;
            height: 160px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid #fff;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            margin-top: -80px;
            transition: transform 0.3s ease;
        }

        .profile-img:hover {
            transform: scale(1.05);
        }

        .profile-body {
            padding: 30px;
        }

        .profile-body h5 {
            font-weight: 600;
        }

        .section-title {
            font-weight: 600;
            color: #4338ca;
            margin-bottom: 15px;
            font-size: 1.15rem;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 6px;
        }

        .info-item {
            margin-bottom: 15px;
        }

        .info-label {
            font-size: 0.9rem;
            color: #6b7280;
        }

        .info-value {
            font-size: 1rem;
            font-weight: 600;
            color: #1e293b;
        }

        .skills-list {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .skill-badge {
            background: linear-gradient(135deg, #e0f2fe, #dbeafe);
            color: #1e40af;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s ease;
        }

        .skill-badge:hover {
            transform: translateY(-2px);
        }

        .status-badge {
            display: inline-block;
            margin-top: 5px;
            background: linear-gradient(135deg, #6366f1, #3b82f6);
            color: #fff;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            box-shadow: 0 3px 8px rgba(99, 102, 241, 0.3);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-9">
                <div class="profile-card">

                    <!-- Header -->
                    <div class="profile-header">
                        <h2>📌 Profile Pegawai 📌</h2>
                    </div>

                    <!-- Body -->
                    <div class="profile-body">
                        <div class="row align-items-center">
                            <div class="col-md-4 text-center">
                                <img src="images/dhita.jpg" alt="Profile" class="profile-img">
                                <style>
                                    .profile-img {
                                        width: 200px;
                                        height: 200px;
                                        object-fit: cover;
                                        border-radius: 50%;
                                    }
                                </style>


                                <h5 class="mt-3">{{ $employee['employee_name'] }}</h5>
                                <p class="text-muted">{{ $employee['position'] }}</p>
                            </div>

                            <div class="col-md-8">
                                <!-- Identitas -->
                                <h5 class="section-title">Informasi Umum</h5>
                                <div class="row">
                                    <div class="col-md-6 info-item">
                                        <p class="info-label">Usia</p>
                                        <p class="info-value">{{ $employee['age'] }} tahun</p>
                                    </div>
                                    <div class="col-md-6 info-item">
                                        <p class="info-label">Tanggal Mulai Bekerja</p>
                                        <p class="info-value">{{ $employee['join_date'] }}</p>
                                    </div>
                                    <div class="col-md-6 info-item">
                                        <p class="info-label">Lama Bekerja</p>
                                        <p class="info-value">{{ round($employee['working_duration']) }} hari</p>
                                        <span class="status-badge">{{ $employee['status'] }}</span>
                                    </div>
                                    <div class="col-md-6 info-item">
                                        <p class="info-label">Gaji Bulanan</p>
                                        <p class="info-value">Rp {{ number_format($employee['salary'], 0, ',', '.') }}</p>
                                    </div>
                                </div>

                                <!-- Skills -->
                                <h5 class="section-title mt-4">Keahlian</h5>
                                <div class="skills-list">
                                    @foreach($employee['skills'] as $skill)
                                    <span class="skill-badge">{{ $skill }}</span>
                                    @endforeach
                                </div>

                                <!-- Karir -->
                                <h5 class="section-title mt-4">Cita-cita Karir</h5>
                                <p class="info-value">{{ $employee['career_goal'] }}</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</body>
</html>