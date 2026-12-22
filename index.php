
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Campus Events Portal</title>

    <!-- Bootstrap 5.3.9 CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
        crossorigin="anonymous"
    >

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/custom.css">
</head>


<body>

    <!-- Navigation Bar -->
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container">

                <a class="navbar-brand fw-bold" href="#home">
                    Campus Events Portal
                </a>

                <!-- Mobile Navigation Toggle -->
                <button
                    class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar"
                    aria-controls="mainNavbar"
                    aria-expanded="false"
                    aria-label="Toggle navigation">

                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navigation Links -->
                <div class="collapse navbar-collapse" id="mainNavbar">
                    <ul class="navbar-nav ms-auto">

                        <li class="nav-item">
                            <a class="nav-link" href="#home">Home</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="#about">About</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="#featured-events">
                                Events
                            </a>
                        </li>

                    </ul>
                </div>

            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="container my-4">

        <!-- Welcome Section -->
        <section id="home" class="mb-4">

            <h1>Welcome to Campus Events Portal</h1>

            <p>
                Welcome to the Campus Events Portal.
                Discover exciting events happening on our campus!
            </p>

        </section>

        <!-- About Section -->
        <section id="about" class="mb-5">

            <h2>About</h2>

            <p>
                This website is helping students to discover
                our campus events.
            </p>

            <p>
                Welcome to explore more information of
                <a href="https://upm.edu.my/"
                   title="Click to find more information about our university!">
                    Universiti Putra Malaysia
                </a>.
            </p>

            <img
                src="images/unnamed.webp"
                alt="UPM campus view"
                width="300"
                height="300"
                class="img-fluid rounded"
            >

        </section>

        
<!-- Featured Events Section -->
<section id="featured-events" class="mb-5">

    <h2 class="mb-3">Featured Events</h2>

    <div class="row g-3">

        <!-- Event 1 -->
        <div class="col-12 col-md-6 col-lg-4">
            <article class="card h-100 shadow-sm">

                <div class="card-body">

                    <span class="badge text-bg-primary mb-2">
                        Campus Life
                    </span>

                    <h3 class="card-title h5">
                        Campus big event1
                    </h3>

                    <p class="card-text">
                        Explore our campus!
                    </p>

                </div>

            </article>
        </div>

        <!-- Event 2 -->
        <div class="col-12 col-md-6 col-lg-4">
            <article class="card h-100 shadow-sm">

                <div class="card-body">

                    <span class="badge text-bg-success mb-2">
                        Food
                    </span>

                    <h3 class="card-title h5">
                        Campus big event2
                    </h3>

                    <p class="card-text">
                        Enjoy delicious food!
                    </p>

                </div>

            </article>
        </div>

        <!-- Event 3 -->
        <div class="col-12 col-md-6 col-lg-4">
            <article class="card h-100 shadow-sm">

                <div class="card-body">

                    <span class="badge text-bg-warning mb-2">
                        Social
                    </span>

                    <h3 class="card-title h5">
                        Campus big event3
                    </h3>

                    <p class="card-text">
                        Make some friends!
                    </p>

                </div>

            </article>
        </div>

    </div>

</section>


<!-- Event Schedule Section -->
<section id="event-schedule" class="mb-5">

    <h2 class="mb-3">Event Schedule</h2>

    <p>
        Check the schedule of our upcoming campus events.
    </p>

    <div class="table-responsive">

        <table class="table table-striped table-bordered text-nowrap">

            <thead class="table-dark">
                <tr>
                    <th scope="col">Event Name</th>
                    <th scope="col">Date</th>
                    <th scope="col">Time</th>
                    <th scope="col">Location</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Campus big event1</td>
                    <td>10 January 2027</td>
                    <td>9:00 AM</td>
                    <td>Main Campus</td>
                </tr>

                <tr>
                    <td>Campus big event2</td>
                    <td>15 January 2027</td>
                    <td>12:00 PM</td>
                    <td>Student Centre</td>
                </tr>

                <tr>
                    <td>Campus big event3</td>
                    <td>20 January 2027</td>
                    <td>3:00 PM</td>
                    <td>Faculty Hall</td>
                </tr>
            </tbody>

        </table>

    </div>

</section>


<!-- Registration Interest Section -->
<section id="registration" class="mb-5">

    <h2 class="mb-3">Registration Interest</h2>

    <p>
        Interested in joining our campus events?
        Fill in the form below.
    </p>

    <form
    id="registrationForm"
    class="needs-validation"
    action="register.php"
    method="POST"
    novalidate
>

        <!-- Name -->
        <div class="mb-3">

            <label for="studentName" class="form-label">
                Full Name
            </label>

            <input
                type="text"
                class="form-control"
                id="studentName"
                name="studentName"
                placeholder="Enter your full name"
                required
            >

            <div class="invalid-feedback">
                Please enter your name.
            </div>

        </div>

        <!-- Email -->
        <div class="mb-3">

            <label for="studentEmail" class="form-label">
                Email Address
            </label>

            <input
                type="email"
                class="form-control"
                id="studentEmail"
                name="studentEmail"
                placeholder="name@example.com"
                required
            >

            <div class="invalid-feedback">
                Please enter a valid email address.
            </div>

        </div>

        <!-- Event Selection -->
        <div class="mb-3">

            <label for="selectedEvent" class="form-label">
                Select an Event
            </label>

            <select
                class="form-select"
                id="selectedEvent"
                name="selectedEvent"
                required
            >

                <option value="" selected disabled>
                    Choose an event
                </option>

                <option value="Campus big event1">
                    Campus big event1
                </option>

                <option value="Campus big event2">
                    Campus big event2
                </option>

                <option value="Campus big event3">
                    Campus big event3
                </option>

            </select>

            <div class="invalid-feedback">
                Please select an event.
            </div>

        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-primary">
            Submit Interest
        </button>

    </form>

    <!-- Submission Feedback -->
    <div
        id="formSuccess"
        class="alert alert-success mt-3 d-none"
        role="status"
        aria-live="polite"
    >
        Your registration interest has been submitted successfully!
    </div>

</section>

    </main>

    <!-- Footer -->
    <footer class="container py-3 border-top">
        <p class="text-center text-muted">
            &copy; 2026 Campus Events Portal
        </p>
    </footer>





    <!-- Bootstrap JavaScript Bundle -->
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
        crossorigin="anonymous">
    </script>

<!-- Registration Form Validation -->
<script>
    const registrationForm = document.getElementById('registrationForm');

    registrationForm.addEventListener('submit', function (event) {

        if (!registrationForm.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }

        registrationForm.classList.add('was-validated');

    });
</script>

</body>
</html>
