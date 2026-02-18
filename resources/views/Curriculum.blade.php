@extends('Layouts.Layout')
@section('title', 'Curriculum Vitae')
@section('content')
<div class="container my-4">
    <div class="text-center mb-4">
        <h1 class="display-5 fw-bold" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); -webkit: text; -webkit-text-fill-color: transparent;">
            <i class="bi bi-person-badge-fill"></i> Curriculum Vitae
        </h1>
    </div>

    <div class="cv shadow-lg" style="border-radius: 15px; overflow: hidden;">
        <aside class="sidebar" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <div class="profile">
                <img src="\imgs\profile.jpg" alt="Foto de perfil">
                <h1>Angel Gabriel Valenzuela Guerrero</h1>
                <p class="title">Técnico en Mantenimientos de Sistemas Electrónicos / Estudiante de TI</p>
            </div>

            <section>
                <h2><i class="bi bi-envelope-fill"></i> Contacto</h2>
                <ul>
                    <li><i class="bi bi-envelope"></i> valenzuelaangelga@gmail.com</li>
                    <li><i class="bi bi-telephone"></i> 871-332-8265</li>
                    <li><i class="bi bi-geo-alt"></i> Matamoros, Coahuila</li>
                    <li><i class="bi bi-flag"></i> México</li>
                    <li><i class="bi bi-github"></i> github.com/1103050311</li>
                </ul>
            </section>

            <section>
                <h2><i class="bi bi-star-fill"></i> Habilidades</h2>
                <ul class="skills">
                    <li><i class="bi bi-code-slash"></i> HTML & CSS</li>
                    <li><i class="bi bi-cup-hot-fill"></i> Java</li>
                    <li><i class="bi bi-database-fill"></i> Bases de datos</li>
                    <li><i class="bi bi-globe"></i> Desarrollo web</li>
                    <li><i class="bi bi-palette-fill"></i> Adobe</li>
                    <li><i class="bi bi-file-text"></i> Office</li>
                </ul>
            </section>
        </aside>

        <main class="content">
            <section>
                <h2><i class="bi bi-person-circle"></i> Perfil Profesional</h2>
                <p>
                    Técnico en Sistemas Electrónicos con habilidades en programación, conexión y mantenimiento de
                    redes y equipos.
                </p>
                <p>
                    Estudiante de tecnologías de la información con experiencia en desarrollo
                    web, bases de datos y proyectos académicos. Apasionado por el aprendizaje
                    continuo y la resolución de problemas.
                </p>
            </section>

            <section>
                <h2><i class="bi bi-briefcase-fill"></i> Experiencia</h2>
                <div class="item">
                    <div class="d-flex justify-content-between align-items-start">
                        <h3>Proyecto Universitario</h3>
                        <span class="badge bg-primary">2024 - 2025</span>
                    </div>
                    <p>
                        Desarrollo de sistemas, bases de datos y proyectos de impacto social para la gestión
                        de inventario y ventas para Distribuciones MADU.
                    </p>
                </div>

                <div class="item mt-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <h3>Experiencia Laboral</h3>
                        <span class="badge bg-success">2021 - 2023</span>
                    </div>
                    <p>
                        Metrólogo de Laboratorio en área dimensional y eléctrica, calibración mantenimiento de
                        equipos de gestión de calidad.
                    </p>
                </div>
            </section>

            <section>
                <h2><i class="bi bi-mortarboard-fill"></i> Educación</h2>
                <div class="item">
                    <div class="d-flex justify-content-between align-items-start">
                        <h3>Técnico Bachiller en Mantenimiento de Sistemas Electrónicos</h3>
                        <span class="badge bg-secondary">2020 - 2023</span>
                    </div>
                </div>
                <div class="item mt-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <h3>Ingeniería en Tecnologías de la Información</h3>
                        <span class="badge bg-info">En curso</span>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <div class="text-center mt-4">
        <a href="/" class="btn btn-outline-secondary btn-lg">
            <i class="bi bi-house"></i> Volver al Inicio
        </a>
    </div>
</div>

<style>
    .cv {
        display: flex;
        max-width: 1000px;
        margin-left: auto;
        margin-right: auto;
        background: #fff;
    }

    .sidebar {
        width: 35%;
        color: #fff;
        padding: 40px 30px;
    }

    .profile {
        text-align: center;
        margin-bottom: 30px;
    }

    .profile img {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        margin-bottom: 15px;
        border: 4px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .profile h1 {
        font-size: 22px;
        font-weight: bold;
    }

    .title {
        font-size: 13px;
        opacity: 0.9;
        margin-top: 10px;
    }

    .sidebar h2 {
        font-size: 16px;
        margin: 25px 0 15px;
        border-bottom: 2px solid rgba(255, 255, 255, 0.4);
        padding-bottom: 8px;
        font-weight: bold;
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
    }

    .sidebar li {
        font-size: 13px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .skills li {
        background: rgba(255, 255, 255, 0.2);
        padding: 8px 12px;
        border-radius: 20px;
        margin-bottom: 8px;
        text-align: center;
        backdrop-filter: blur(10px);
        transition: all 0.3s;
    }

    .skills li:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateX(5px);
    }

    .content {
        width: 65%;
        padding: 40px;
    }

    .content h2 {
        color: #43e97b;
        margin-bottom: 20px;
        border-bottom: 3px solid #e5e7eb;
        padding-bottom: 10px;
        font-weight: bold;
    }

    .item {
        margin-bottom: 20px;
    }

    .item h3 {
        font-size: 16px;
        color: #111827;
        font-weight: 600;
    }

    .content p {
        font-size: 14px;
        line-height: 1.7;
        margin-top: 8px;
        margin-bottom: 5px;
        color: #4b5563;
    }
</style>
@endsection