<?php

// Authenticate and initialize safe database configurations
require_once __DIR__ . '/auth/auth.php';

?>

<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Rules</title>
    <link rel="stylesheet" href="./css/index-styles.css">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Animations & Keyframes */
        @keyframes containerFadeIn { 0% { opacity: 0; transform: translateY(40px); } 100% { opacity: 1; transform: translateY(0); } }
        
        /* Global & Hero Banner Container */
        .policy-container { width: 100%; background: linear-gradient(180deg, var(--bg-secondary, #f1f5f9) 0%, var(--bg-primary, #ffffff) 100%); border-bottom: 1px solid var(--card-border, #e2e8f0); box-sizing: border-box; padding: 6rem 2rem; animation: containerFadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; font-family: 'Poppins', sans-serif; }
        .policy-section { max-width: 1200px; margin: 0 auto; display: flex; flex-direction: column; gap: 2rem; }

        /* Enhanced Card Design for Divs */
        .policy-card { background: var(--card-bg, #ffffff); border: 1px solid var(--card-border, #e2e8f0); border-radius: 16px; padding: 2.5rem; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03); text-align: left; transition: transform 0.3s ease, box-shadow 0.3s ease; }
        .policy-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0, 0, 0, 0.06); }

        /* Typography inside cards */
        .policy-card h2.section-title { font-size: 1.75rem; font-weight: 700; letter-spacing: -0.02em; margin: 0 0 1.5rem 0; color: var(--accent, #2563eb); border-bottom: 2px solid var(--bg-secondary, #f1f5f9); padding-bottom: 0.75rem; }
        .policy-card h3 { font-size: 1.25rem; font-weight: 600; margin: 1.5rem 0 1rem 0; color: var(--text-primary, #1e293b); }
        .policy-card h4 { font-size: 1.1rem; font-weight: 600; margin: 1.25rem 0 0.5rem 0; color: var(--text-primary, #334155); }
        .policy-card p, .policy-card li { font-size: 1rem; line-height: 1.7; color: var(--text-secondary, #475569); margin: 0 0 1rem 0; }
        .policy-card ul, .policy-card ol { margin-left: 1.5rem; margin-bottom: 1.5rem; }
        .policy-card li { margin-bottom: 0.5rem; }

        /* Flex Lists for Fee Breakdowns */
        .flex-list { list-style: none; margin-left: 0 !important; padding: 0; max-width: 600px; }
        .flex-list li { display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px dashed var(--card-border, #cbd5e1); font-weight: 500; }
        .flex-list li.total-row { font-weight: 700; border-bottom: none; color: var(--accent, #2563eb); font-size: 1.1rem; }

        /* Table Design */
        .table-responsive { overflow-x: auto; margin: 1.5rem 0; border-radius: 8px; box-shadow: 0 0 0 1px var(--card-border, #e2e8f0); }
        .styled-table { width: 100%; border-collapse: collapse; min-width: 700px; text-align: left; }
        .styled-table thead tr { background-color: var(--accent, #2563eb); color: #ffffff; }
        .styled-table th, .styled-table td { padding: 1rem 1.25rem; }
        .styled-table tbody tr { border-bottom: 1px solid var(--card-border, #e2e8f0); transition: background-color 0.2s ease; }
        .styled-table tbody tr:nth-of-type(even) { background-color: var(--bg-secondary, #f8fafc); }
        .styled-table tbody tr:hover { background-color: var(--bg-secondary, #f1f5f9); }
        .styled-table tbody tr:last-of-type { border-bottom: 2px solid var(--accent, #2563eb); }

        /* DARK MODE OVERRIDES */
        body.dark .policy-card, [data-theme="dark"] .policy-card { background: #1e293b; border-color: #334155; box-shadow: 0 4px 20px rgba(0,0,0,0.2); }
        body.dark .policy-card h2.section-title, [data-theme="dark"] .policy-card h2.section-title { border-bottom-color: #334155; }
        body.dark .policy-card h3, body.dark .policy-card h4, [data-theme="dark"] .policy-card h3, [data-theme="dark"] .policy-card h4 { color: #f8fafc; }
        body.dark .policy-card p, body.dark .policy-card li, [data-theme="dark"] .policy-card p, [data-theme="dark"] .policy-card li { color: #cbd5e1; }
        body.dark .flex-list li, [data-theme="dark"] .flex-list li { border-bottom-color: #475569; }
        body.dark .table-responsive, [data-theme="dark"] .table-responsive { box-shadow: 0 0 0 1px #475569; }
        body.dark .styled-table tbody tr, [data-theme="dark"] .styled-table tbody tr { border-bottom-color: #475569; }
        body.dark .styled-table tbody tr:nth-of-type(even), [data-theme="dark"] .styled-table tbody tr:nth-of-type(even) { background-color: #0f172a; }
        body.dark .styled-table tbody tr:hover, [data-theme="dark"] .styled-table tbody tr:hover { background-color: #334155; }

        /* RESPONSIVE QUERIES */
        @media screen and (max-width: 1024px) { .policy-container { padding: 4rem 1.5rem; } }
        @media screen and (max-width: 768px) { .policy-card { padding: 1.5rem; } .policy-card h2.section-title { font-size: 1.5rem; } .styled-table th, .styled-table td { padding: 0.75rem 1rem; font-size: 0.9rem; } }
    </style>
</head>
<body>

    <?php include("header.php"); ?>

    <div class="policy-container">
        <div class="policy-section">
            
            <!-- Section A -->
            <div class="policy-card">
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
            </div>

            <!-- Section B -->
            <div class="policy-card">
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
            </div>

            <!-- Section C -->
            <div class="policy-card">    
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
            </div>

            <!-- Section D -->
            <div class="policy-card">        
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
            </div>

        </div>
    </div>

    <?php include("footer.php"); ?>

</body>
</html>