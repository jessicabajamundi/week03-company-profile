@extends('layouts.app')

@section('content')

<section class="page-header">

    <div class="container">

        <h1>Contact Us</h1>

        <p>
            We would be happy to hear from you.
        </p>

    </div>

</section>


<section class="section">

    <div class="container contact-grid">


        <!-- Contact Form -->
        <div class="contact-form">

            <h2>
                Send Us a Message
            </h2>

            <p>
                Fill out the form below to get in touch with us.
            </p>


            <form>

                <label>
                    Full Name
                </label>

                <input
                    type="text"
                    placeholder="Enter your full name"
                >


                <label>
                    Email Address
                </label>

                <input
                    type="email"
                    placeholder="Enter your email"
                >


                <label>
                    Subject
                </label>

                <input
                    type="text"
                    placeholder="Enter subject"
                >


                <label>
                    Message
                </label>

                <textarea
                    rows="5"
                    placeholder="Write your message"
                ></textarea>


                <button type="button" class="btn">
                    Send Message
                </button>

            </form>

        </div>


        <!-- Contact Information -->
        <div class="contact-info">

            <h2>
                Contact Information
            </h2>


            <div class="contact-item">

                <strong>Address</strong>

                <p>
                    Robinson Sta. Rosa
                </p>

            </div>


            <div class="contact-item">

                <strong>Email</strong>

                <p>
                    nephroasiadialysiscenter@gmail.com
                </p>

            </div>


            <div class="contact-item">

                <strong>Phone</strong>

                <p>
                    +63 917 107 0910
                </p>

            </div>


            <div class="contact-item">

                <strong>Social Media</strong>

                <p>
                    Facebook
                </p>

                <p>
                    Instagram
                </p>

                <p>
                    LinkedIn
                </p>

            </div>


            <!-- Google Map -->
            <div class="map">

                <iframe
                    src="https://www.google.com/maps?q=Philippines&output=embed"
                    width="100%"
                    height="300"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>

            </div>

        </div>

    </div>

</section>

@endsection