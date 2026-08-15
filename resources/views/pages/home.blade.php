@extends('layouts.app')

@section('content')

<!-- Hero Banner -->
<section class="hero">

    <div class="container hero-content">

        <div class="hero-text">

            <p class="hero-subtitle">
                NEPHROASIA DIALYSIS CENTER INC.
            </p>

            <h1>
                Your Preferred Partner for Quality and Efficient Renal Care
            </h1>

            <p>
                We provide reliable and compassionate dialysis care
                to help patients live healthier and better lives.
            </p>

        </div>

    </div>

</section>


<!-- Team Photo Section -->
<section class="section team-section">

    <div class="container team-container">

        <div class="team-photo-wrapper">
            <img src="{{ asset('images/crew.jpg') }}" alt="NephroAsia Dialysis Center Team" class="team-photo">
        </div>

        <div class="team-text">
            <p class="team-subtitle">WHO WE ARE</p>
            <h2 class="team-title">Nephro Asia of Dialysis Centers</h2>
            <p class="team-description">
                The provider of choice in serving patients with Kidney disease. The partner of choice of Nephrologist and Health Care Institutions. The employer of choice in the health care industry. With our vast experience and resources in the Dialysis Industry, we aim to be the leader and the best in what we do.
            </p>
            <a href="/about" class="btn-read-more">
                READ MORE <span class="btn-arrow">→</span>
            </a>
        </div>

    </div>

</section>


<!-- What We Offer Section (below crew picture) -->
<section class="section offer-section">

    <div class="container offer-container">

        <div class="offer-left">

            <p class="offer-subtitle">
                WHAT WE OFFER
            </p>

            <h2 class="offer-title">
                Making Quality Dialysis<br>more Affordable and<br>Accessible
            </h2>

            <p class="offer-description">
                Our commitment to quality care begins with our highly skilled and compassionate team of nurses, dieticians, and technicians, headed by Specialty Board Certified Nephrologists and in-house physicians.
            </p>
            <a href="/services" class="btn-read-more">
                READ MORE <span class="btn-arrow">→</span>
            </a>

        </div>

        <div class="offer-right">
            <div class="offer-photo-wrapper">
                <img src="{{ asset('images/crew2.jpg') }}" alt="NephroAsia Quality Care Team" class="offer-photo">
            </div>
        </div>

    </div>

</section>


<!-- Company Introduction -->
<section class="section">

    <div class="container">

        <div class="section-title">

            <p class="subtitle">
                ABOUT US
            </p>

            <h2>
                Welcome to NephroAsia
            </h2>

        </div>

        <div class="intro">

            <p>
                NephroAsia Dialysis Center Inc. is dedicated to providing
                safe and quality dialysis services to patients with kidney
                conditions.
            </p>

            <p>
                Our healthcare team works together to provide a comfortable
                environment and compassionate care for every patient.
            </p>

        </div>

    </div>

</section>


<!-- Featured Services -->
<section class="section services-section">

    <div class="container">

        <div class="section-title">

            <p class="subtitle">
                WHAT WE OFFER
            </p>

            <h2>
                Featured Services
            </h2>

        </div>

        <div class="cards">

            <div class="card">

                <div class="service-icon">
                    💧
                </div>

                <h3>
                    Hemodialysis
                </h3>

                <p>
                    Professional dialysis treatment provided
                    in a safe and comfortable environment.
                </p>

            </div>


            <div class="card">

                <div class="service-icon">
                    🩺
                </div>

                <h3>
                    Kidney Consultation
                </h3>

                <p>
                    Medical consultation and guidance for
                    patients with kidney concerns.
                </p>

            </div>


            <div class="card">

                <div class="service-icon">
                    ❤️
                </div>

                <h3>
                    Patient Care
                </h3>

                <p>
                    Compassionate support focused on the
                    comfort and well-being of our patients.
                </p>

            </div>

        </div>

    </div>

</section>


<!-- Call To Action -->
<section class="cta">

    <div class="container">

        <h2>
            Need Quality Dialysis Care?
        </h2>

        <p>
            Get in touch with NephroAsia Dialysis Center Inc.
        </p>

        <a href="/contact" class="btn btn-light">
            Contact Us Today
        </a>

    </div>

</section>

@endsection