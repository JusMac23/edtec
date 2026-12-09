<?php

// Authenticate and initialize safe database configurations
require_once __DIR__ . '/auth/auth.php';

?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Rules - EDTEC Academy</title>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <script>
        (function () {
            var t = localStorage.getItem('theme');
            if (t === 'dark' || (!t && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else if (t === 'light') {
                document.documentElement.setAttribute('data-theme', 'light');
            }
            document.documentElement.classList.add('edtec-js', 'edtec-entering');
        })();
    </script>
    <link rel="stylesheet" href="./css/effects.css">
    <script src="./js/effects.js" defer></script>
    
    <style>
        /* Theme System Aligned with Courses Design */
        :root { --page-bg: #f8fafc; --card-bg: #ffffff; --card-border: rgba(226, 232, 240, 0.8); --text-main: #0f172a; --text-subtle: #64748b; --accent-primary: #4f46e5; --accent-primary-hover: #4338ca; --accent-amber: #f59e0b; --badge-bg: rgba(79, 70, 229, 0.08); --badge-border: rgba(79, 70, 229, 0.2); --badge-text: #4f46e5; --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05); --shadow-md: 0 10px 25px -5px rgba(15, 23, 42, 0.08); }

        [data-theme="dark"], body.dark { --page-bg: #020617; --card-bg: #0f172a; --card-border: rgba(255, 255, 255, 0.08); --text-main: #f8fafc; --text-subtle: #94a3b8; --accent-primary: #6366f1; --accent-primary-hover: #818cf8; --accent-amber: #fbbf24; --badge-bg: rgba(99, 102, 241, 0.15); --badge-border: rgba(99, 102, 241, 0.3); --badge-text: #a5b4fc; --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.3); --shadow-md: 0 10px 25px -5px rgba(0, 0, 0, 0.4); }

        body { background-color: var(--page-bg); color: var(--text-main); font-family: 'Inter', 'Poppins', -apple-system, sans-serif; margin: 0; min-height: 100vh; display: flex; flex-direction: column; transition: background-color 0.3s ease, color 0.3s ease; }

        /* Hero Container */
        .hero-banner { width: 100%; padding: 3.5rem 1.5rem 2.5rem; background: linear-gradient(180deg, var(--card-bg) 0%, var(--page-bg) 100%); border-bottom: 1px solid var(--card-border); text-align: center; box-sizing: border-box; }
        .hero-banner-content { max-width: 900px; margin: 0 auto; }
        .hero-banner span { color: var(--accent-amber); font-size: 0.85rem; font-weight: 800; letter-spacing: 0.12em; text-transform: uppercase; display: block; margin-bottom: 0.5rem; }
        .hero-banner h1 { font-size: clamp(2rem, 4vw, 3rem); font-weight: 800; letter-spacing: -0.025em; color: var(--text-main); margin: 0 0 1rem 0; line-height: 1.2; }
        .hero-banner p { font-size: 1.1rem; color: var(--text-subtle); margin: 0; line-height: 1.6; }

        /* Main Content Container */
        main.policy-wrapper { flex: 1; max-width: 1200px; width: 100%; margin: 0 auto; padding: 3rem 1.5rem 5rem; box-sizing: border-box; display: flex; flex-direction: column; gap: 2.5rem; }

        /* Policy Card Styling */
        .policy-card { background-color: var(--card-bg); border: 1px solid var(--card-border); border-radius: 16px; padding: 2.5rem; box-shadow: var(--shadow-sm); transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease; position: relative; overflow: hidden; }
        .policy-card::before { content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%; background: linear-gradient(180deg, var(--accent-primary) 0%, var(--accent-amber) 100%); }
        .policy-card:hover { box-shadow: var(--shadow-md); border-color: rgba(99, 102, 241, 0.3); }

        /* Typography Inside Cards */
        .section-title { font-size: clamp(1.5rem, 3vw, 2.25rem); font-weight: 800; color: var(--text-main); letter-spacing: -0.02em; margin: 0 0 1.5rem 0; line-height: 1.25; }
        .policy-card h3 { color: var(--badge-text); font-size: 1.25rem; font-weight: 700; margin: 2rem 0 1rem; }
        .policy-card h4 { color: var(--text-main); font-size: 1.05rem; font-weight: 600; margin: 1.5rem 0 0.75rem; }
        .policy-card p { font-size: 1.025rem; line-height: 1.7; color: var(--text-subtle); margin: 0 0 1.25rem 0; text-align: justify; }
        .policy-card strong { color: var(--text-main); }
        .policy-card em { color: var(--accent-amber); font-style: normal; font-size: 0.9rem; font-weight: 600; }

        /* Lists */
        .policy-card ul:not(.flex-list), .policy-card ol { color: var(--text-subtle); line-height: 1.7; padding-left: 1.25rem; margin-bottom: 1.5rem; }
        .policy-card ul:not(.flex-list) li, .policy-card ol li { margin-bottom: 0.5rem; }

        /* Flex List (Schedules/Breakdowns) */
        .flex-list { list-style: none; padding: 0; margin: 0 0 1.5rem 0; border: 1px solid var(--card-border); border-radius: 8px; overflow: hidden; }
        .flex-list li { display: flex; justify-content: space-between; padding: 1rem 1.5rem; background: var(--card-bg); border-bottom: 1px solid var(--card-border); color: var(--text-subtle); font-weight: 500; }
        .flex-list li:last-child { border-bottom: none; }
        .flex-list li span:last-child { color: var(--text-main); font-weight: 700; }
        .flex-list li.total-row { background-color: var(--badge-bg); color: var(--text-main); font-weight: 800; }
        .flex-list li.total-row span { color: var(--badge-text); }

        /* Table Styling */
        .table-responsive { overflow-x: auto; margin-bottom: 1.5rem; border-radius: 8px; border: 1px solid var(--card-border); }
        .styled-table { width: 100%; border-collapse: collapse; text-align: left; background: var(--card-bg); }
        .styled-table thead tr { background-color: var(--page-bg); color: var(--text-main); }
        .styled-table th { padding: 1rem 1.5rem; font-weight: 700; border-bottom: 2px solid var(--card-border); white-space: nowrap; }
        .styled-table td { padding: 1rem 1.5rem; border-bottom: 1px solid var(--card-border); color: var(--text-subtle); }
        .styled-table tbody tr:hover { background-color: var(--page-bg); }
        .styled-table tbody tr:last-of-type td { border-bottom: none; }

        /* Animations */
        @keyframes containerFadeIn { 0% { opacity: 0; transform: translateY(20px); } 100% { opacity: 1; transform: translateY(0); } }
        .animate-fade-in { animation: containerFadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        /* Responsive */
        @media screen and (max-width: 768px) {
            .hero-banner { padding: 2.5rem 1rem 1.5rem; }
            main.policy-wrapper { padding: 2rem 1rem 3rem; gap: 1.75rem; }
            .policy-card { padding: 1.5rem; }
            .flex-list li, .styled-table th, .styled-table td { padding: 0.75rem 1rem; }
        }
    </style>
</head>
<body>

    <?php include("header.php"); ?>

    <!-- Hero Header Banner -->
    <section class="hero-banner">
        <div class="hero-banner-content">
            <span>// INSTITUTIONAL POLICIES</span>
            <h1>Academic Rules & Regulations</h1>
            <p>A comprehensive guide to EDTEC Academy's grading systems, admission procedures, attendance policies, and fee structures.</p>
            <nav class="edtec-quick-pills" aria-label="Academic Rules Sections">
                <a href="#fees-breakdown" class="edtec-quick-pill">
                    <span class="material-symbols-outlined">payments</span>
                    Tuition &amp; Fees
                </a>
                <a href="#grading-system" class="edtec-quick-pill">
                    <span class="material-symbols-outlined">grading</span>
                    Grading System
                </a>
                <a href="#entry-requirements" class="edtec-quick-pill">
                    <span class="material-symbols-outlined">fact_check</span>
                    Entry Requirements
                </a>
                <a href="#attendance-rules" class="edtec-quick-pill">
                    <span class="material-symbols-outlined">event_available</span>
                    Attendance Rules
                </a>
            </nav>
        </div>
    </section>

    <!-- Main Content -->
    <main class="policy-wrapper">
            
        <!-- Section A -->
        <article id="fees-breakdown" class="policy-card animate-fade-in" style="animation-delay: 0.1s;">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">payments</span>
            <h2 class="section-title">A. Schedule and Breakdown of Tuition and Other Fees</h2>
            
            <h3>Tuition Fee Schedule</h3>
            <ul class="flex-list">
                <li><span>Prelim</span> <span>20%</span></li>
                <li><span>Midterm</span> <span>20%</span></li>
                <li><span>Final</span> <span>20%</span></li>
                <li><span>Post Assessment</span> <span>40%</span></li>
                <li class="total-row"><span>Total</span> <span>100%</span></li>
            </ul>

            <h3>Breakdown of Tuition Fees</h3>
            <ul>
                <li><strong>₱ 150</strong> / unit</li>
                <li><strong>₱ 1,200</strong> miscellaneous fee</li>
            </ul>
        </article>

        <!-- Section B -->
        <article id="grading-system" class="policy-card animate-fade-in" style="animation-delay: 0.2s;">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">grading</span>
            <h2 class="section-title">B. Documented Grading System</h2> 
            <p>EDTEC Academy Inc. makes use of the Cumulate Grading System wherein the average per subject at the end of the course will be computed up to the second decimal place.</p>
            
            <h3>1. Descriptive Interpretation</h3>
            <div class="table-responsive">
                <table class="styled-table">
                    <thead>
                        <tr>
                            <th>Numerical Grades</th>
                            <th>Point Value</th>
                            <th>Letter Grades</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>96-100</td><td>1.00</td><td>Competent</td><td>Excellent Academic Performance</td></tr>
                        <tr><td>91-95</td><td>1.25</td><td>Competent</td><td>Very Good Academic Performance</td></tr>
                        <tr><td>87-90</td><td>1.50</td><td>Competent</td><td>Good Academic Performance</td></tr>
                        <tr><td>84-86</td><td>2.00</td><td>Competent</td><td>Very Satisfactory Academic Performance</td></tr>
                        <tr><td>81-83</td><td>2.25</td><td>Competent</td><td>Satisfactory Academic Performance</td></tr>
                        <tr><td>78-80</td><td>2.50</td><td>Competent</td><td>Fair Academic Performance</td></tr>
                        <tr><td>75-77</td><td>3.00</td><td>Competent</td><td>Passing Academic Performance</td></tr>
                        <tr><td>74 and below</td><td>5.00</td><td>Not yet Competent</td><td>Fail</td></tr>
                        <tr><td>AF</td><td>NA</td><td>Not yet Competent</td><td>Failure Due to Excessive Absences</td></tr>
                        <tr><td>WP</td><td>NA</td><td>Not yet Competent</td><td>Withdrawal with Permission</td></tr>
                        <tr><td>INC</td><td>NA</td><td>Not yet Competent</td><td>Incomplete</td></tr>
                    </tbody>
                </table>
            </div>

            <h3>2. Computation of Grades</h3>
            <p>Using Cumulative System, grades are compounded based on given percentage for each grading period. The Accumulated Grade (AG) is computed by adding the products of the Point Value and the Number of Units per subject. To determine the QPI, the AG is divided by the total number of units.</p>
            
            <h4>a. For Preliminary, Midterm and Final grading period</h4>
            <ul class="flex-list">
                <li><span>Quizzes</span> <span>20%</span></li>
                <li><span>Examination</span> <span>35%</span></li>
                <li><span>Conduct</span> <span>15%</span></li>
                <li><span>Recitation</span> <span>15%</span></li>
                <li><span>Attendance</span> <span>15%</span></li>
                <li class="total-row"><span>Total</span> <span>100%</span></li>
            </ul>

            <h4>b. For Post Assessment</h4>
            <ul class="flex-list">
                <li><span>Theory</span> <span>40%</span></li>
                <li><span>Application</span> <span>60%</span></li>
                <li class="total-row"><span>Total</span> <span>100%</span></li>
            </ul>
        </article>

        <!-- Section C -->
        <article id="entry-requirements" class="policy-card animate-fade-in" style="animation-delay: 0.3s;">    
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">fact_check</span>
            <h2 class="section-title">C. Entry Requirements for the Program</h2> 
            
            <h3>Admission Procedure</h3>
            <ol>
                <li>The applicant must first take and pass the Entrance Examination.</li>
                <li>If the applicant passes the examination, he/she then fills out two (2) copies of the Application for admission form and submit the same to the enrolling officer with the respective requirements.</li>
            </ol>
            <p><em>* Follow the procedures for enrollment prescribed by the Enrolling Officer.</em></p>

            <h3>Requirements</h3>
            
            <h4>For Freshmen:</h4>
            <ol type="a">
                <li>Original copy of form 138 (High School Report Card) with General Average of not Lower than 80%.</li>
                <li>Photocopy of High School Diploma</li>
                <li>Certificate of Good Moral Character</li>
                <li>Two (2) pieces 2x2 colored pictures with white background and name tag.</li>
                <li>One (1) piece 1x1 colored picture with white background</li>
                <li>Photocopy of Birth Certificate From NSO/PSA</li>
            </ol>

            <h4>For Transferees:</h4>
            <ol type="a">
                <li>Official Transcript of Record</li>
                <li>Certificate of Good Moral Character</li>
                <li>Two (2) pieces 1x1 colored pictures with white background and name tag</li>
                <li>One (1) piece 1x1 colored picture with white background.</li>
                <li>Honorable Dismissal</li>
                <li>Photocopy of Birth certificate From (NSO/PSA)</li>
            </ol>

            <h4>For Re-Admission (Exempted from requirement No. 1):</h4>
            <ol type="a">
                <li>Settle all outstanding back accounts to the Treasurer’s Office.</li>
                <li>Secure and submit a duly accomplished Clearance Form to the Registrar.</li>
            </ol>

            <div style="margin-top:1.75rem;padding:1.15rem 1.35rem;border-radius:12px;background:var(--badge-bg);border:1px solid var(--badge-border);display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
                <div>
                    <strong style="display:block;font-size:1rem;color:var(--text-main);">Ready to submit your application?</strong>
                    <span style="font-size:0.88rem;color:var(--text-subtle);">Fill out the online enrollment form and track your Registrar receipt or requirements status.</span>
                </div>
                <div style="display:flex;align-items:center;flex-wrap:wrap;gap:0.65rem;">
                    <a href="enroll-status.php" style="display:inline-flex;align-items:center;gap:0.45rem;padding:0.62rem 1.2rem;border-radius:9999px;background:var(--card-bg);color:var(--text-main);border:1px solid var(--card-border);text-decoration:none;font-size:0.88rem;font-weight:600;">
                        <span class="material-symbols-outlined" style="font-size:18px;">receipt_long</span>
                        Check Status &amp; Receipt
                    </a>
                    <a href="enroll.php" style="display:inline-flex;align-items:center;gap:0.45rem;padding:0.65rem 1.35rem;border-radius:9999px;background:linear-gradient(135deg,#ea580c,#f59e0b);color:#ffffff;text-decoration:none;font-size:0.9rem;font-weight:700;box-shadow:0 6px 16px -4px rgba(234,88,12,0.4);">
                        <span class="material-symbols-outlined" style="font-size:18px;">how_to_reg</span>
                        Enroll Now
                    </a>
                </div>
            </div>
        </article>

        <!-- Section D -->
        <article id="attendance-rules" class="policy-card animate-fade-in" style="animation-delay: 0.4s;">        
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">event_available</span>
            <h2 class="section-title">D. Rules on Attendance</h2>  
            
            <h3>A. Policies</h3>
            <ol>
                <li>A student/trainee is expected to come on or before the scheduled class hours.</li>
                <li>Attendance shall be checked before the start of the class. Arrival beyond 15 minutes after the start of the class is considered an absence. Three (3) times of tardiness is equivalent to one (1) absence.</li>
                <li>Allowable absences shall be as follows:
                    <ul>
                        <li>2 units – 4 hours</li>
                        <li>3 units – 6 hours</li>
                        <li>6 units – 12 hours</li>
                    </ul>
                </li>
                <li>Absence by reason of sickness will not be considered an excuse unless the student presents a Medical Certificate with a date corresponding to the day or days of absence.</li>
                <li>Students/trainees who intend to be absent for any other reasons such as Religious functions and the like shall notify all teachers/instructors concerned at least three (3) days prior to the intended date of absence.</li>
                <li>It is the responsibility of every student/trainee to cope with the lecture-discussion he/she missed during his/her absence.</li>
                <li>It is up to the teacher/instructor whether or not to give a Special Quiz or Quizzes missed by the students due to tardiness or absences.</li>
            </ol>

            <h3>B. Penalties</h3>
            <ol>
                <li>Any student/trainee who incurred absences beyond the Allowable Number of Absences will automatically be dropped from the subject and will receive a grade of <strong>Failed Due to Excessive Absences</strong> which is equivalent to 60%.</li>
                <li>In case the subject teacher or instructor decided not to give a special quiz, the absent student/trainee will receive a score of zero (0) equivalent to 60% for the missed quiz or quizzes.</li>
            </ol>
        </article>

    </main>

    <?php include("footer.php"); ?>

</body>
</html>