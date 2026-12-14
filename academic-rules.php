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
    <link rel="stylesheet" href="./public/assets/css/tailwind-site.css">
    <script src="./js/effects.js" defer></script>
</head>
<body class="bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-50 font-sans m-0 min-h-screen flex flex-col transition-colors duration-300 ease-in-out">

    <?php include("header.php"); ?>

    <!-- Hero Header Banner -->
    <section class="hero-banner w-full pt-14 px-6 pb-10 bg-linear-to-b from-white to-slate-50 dark:from-slate-900 dark:to-slate-950 border-b border-slate-200/80 dark:border-white/8 text-center box-border max-[768px]:pt-10 max-[768px]:px-4 max-[768px]:pb-6">
        <div class="hero-banner-content max-w-[900px] mx-auto">
            <span class="text-amber-500 dark:text-amber-400 text-[0.85rem] font-extrabold tracking-[0.12em] uppercase block mb-2">// INSTITUTIONAL POLICIES</span>
            <h1 class="text-[clamp(2rem,4vw,3rem)] font-extrabold tracking-[-0.025em] text-slate-900 dark:text-slate-50 mt-0 mb-4 leading-[1.2]">Academic Rules & Regulations</h1>
            <p class="text-[1.1rem] text-slate-500 dark:text-slate-400 m-0 leading-[1.6]">A comprehensive guide to EDTEC Academy's grading systems, admission procedures, attendance policies, and fee structures.</p>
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

    <?php
        $policyCardClasses = "policy-card animate-fade-in bg-white dark:bg-slate-900 border border-slate-200/80 dark:border-white/8 rounded-2xl p-10 shadow-[0_4px_6px_-1px_rgba(0,0,0,0.05),0_2px_4px_-2px_rgba(0,0,0,0.05)] dark:shadow-[0_4px_6px_-1px_rgba(0,0,0,0.3)] transition-[transform,box-shadow,border-color] duration-300 ease-in-out relative overflow-hidden before:content-[''] before:absolute before:top-0 before:left-0 before:w-1 before:h-full before:bg-linear-to-b before:from-indigo-600 before:to-amber-500 dark:before:from-indigo-500 dark:before:to-amber-400 hover:shadow-[0_10px_25px_-5px_rgba(15,23,42,0.08)] dark:hover:shadow-[0_10px_25px_-5px_rgba(0,0,0,0.4)] hover:border-indigo-500/30 max-[768px]:p-6 [&_h3]:text-indigo-600 dark:[&_h3]:text-indigo-300 [&_h3]:text-[1.25rem] [&_h3]:font-bold [&_h3]:mt-8 [&_h3]:mb-4 [&_h4]:text-slate-900 dark:[&_h4]:text-slate-50 [&_h4]:text-[1.05rem] [&_h4]:font-semibold [&_h4]:mt-6 [&_h4]:mb-3 [&_p]:text-[1.025rem] [&_p]:leading-[1.7] [&_p]:text-slate-500 dark:[&_p]:text-slate-400 [&_p]:mt-0 [&_p]:mb-5 [&_p]:text-justify [&_strong]:text-slate-900 dark:[&_strong]:text-slate-50 [&_em]:text-amber-500 dark:[&_em]:text-amber-400 [&_em]:not-italic [&_em]:text-[0.9rem] [&_em]:font-semibold [&>ul:not(.flex-list)]:text-slate-500 dark:[&>ul:not(.flex-list)]:text-slate-400 [&>ul:not(.flex-list)]:leading-[1.7] [&>ul:not(.flex-list)]:pl-5 [&>ul:not(.flex-list)]:mb-6 [&>ul:not(.flex-list)]:list-disc [&>ol]:text-slate-500 dark:[&>ol]:text-slate-400 [&>ol]:leading-[1.7] [&>ol]:pl-5 [&>ol]:mb-6 [&>ol]:list-decimal [&>ol_ul]:list-disc [&>ol_ul]:pl-5 [&>ol_ul]:mt-2 [&_li]:mb-2";
        $policyHeadingClasses = "text-[clamp(1.5rem,3vw,2.25rem)] font-extrabold text-slate-900 dark:text-slate-50 tracking-[-0.02em] mt-0 mb-6 leading-[1.25]";
        $flexListClasses = "flex-list list-none p-0 mt-0 mb-6 border border-slate-200/80 dark:border-white/8 rounded-lg overflow-hidden [&>li]:flex [&>li]:justify-between [&>li]:py-4 [&>li]:px-6 [&>li]:bg-white dark:[&>li]:bg-slate-900 [&>li]:border-b [&>li]:border-slate-200/80 dark:[&>li]:border-white/8 [&>li]:text-slate-500 dark:[&>li]:text-slate-400 [&>li]:font-medium [&>li]:mb-0 [&>li:last-child]:border-b-0 [&>li>span:last-child]:text-slate-900 dark:[&>li>span:last-child]:text-slate-50 [&>li>span:last-child]:font-bold [&>li.total-row]:bg-indigo-600/8 dark:[&>li.total-row]:bg-indigo-500/15 [&>li.total-row]:text-slate-900 dark:[&>li.total-row]:text-slate-50 [&>li.total-row]:font-extrabold [&>li.total-row>span]:text-indigo-600 dark:[&>li.total-row>span]:text-indigo-300 max-[768px]:[&>li]:py-3 max-[768px]:[&>li]:px-4";
    ?>

    <!-- Main Content -->
    <main class="flex-1 max-w-[1200px] w-full mx-auto pt-12 px-6 pb-20 box-border flex flex-col gap-10 max-[768px]:pt-8 max-[768px]:px-4 max-[768px]:pb-12 max-[768px]:gap-7">
            
        <!-- Section A -->
        <article id="fees-breakdown" class="<?= $policyCardClasses ?> [animation-delay:0.1s]">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">payments</span>
            <h2 class="<?= $policyHeadingClasses ?>">A. Schedule and Breakdown of Tuition and Other Fees</h2>
            
            <h3>Tuition Fee Schedule</h3>
            <ul class="<?= $flexListClasses ?>">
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
        <article id="grading-system" class="<?= $policyCardClasses ?> [animation-delay:0.2s]">
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">grading</span>
            <h2 class="<?= $policyHeadingClasses ?>">B. Documented Grading System</h2> 
            <p>EDTEC Academy Inc. makes use of the Cumulate Grading System wherein the average per subject at the end of the course will be computed up to the second decimal place.</p>
            
            <h3>1. Descriptive Interpretation</h3>
            <div class="overflow-x-auto mb-6 rounded-lg border border-slate-200/80 dark:border-white/8">
                <table class="styled-table w-full border-collapse text-left bg-white dark:bg-slate-900 [&_thead_tr]:bg-slate-50 dark:[&_thead_tr]:bg-slate-950 [&_thead_tr]:text-slate-900 dark:[&_thead_tr]:text-slate-50 [&_th]:py-4 [&_th]:px-6 [&_th]:font-bold [&_th]:border-b-2 [&_th]:border-slate-200/80 dark:[&_th]:border-white/8 [&_th]:whitespace-nowrap [&_td]:py-4 [&_td]:px-6 [&_td]:border-b [&_td]:border-slate-200/80 dark:[&_td]:border-white/8 [&_td]:text-slate-500 dark:[&_td]:text-slate-400 [&_tbody_tr:hover]:bg-slate-50 dark:[&_tbody_tr:hover]:bg-slate-950 [&_tbody_tr:last-of-type_td]:border-b-0 max-[768px]:[&_th]:py-3 max-[768px]:[&_th]:px-4 max-[768px]:[&_td]:py-3 max-[768px]:[&_td]:px-4">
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
            <ul class="<?= $flexListClasses ?>">
                <li><span>Quizzes</span> <span>20%</span></li>
                <li><span>Examination</span> <span>35%</span></li>
                <li><span>Conduct</span> <span>15%</span></li>
                <li><span>Recitation</span> <span>15%</span></li>
                <li><span>Attendance</span> <span>15%</span></li>
                <li class="total-row"><span>Total</span> <span>100%</span></li>
            </ul>

            <h4>b. For Post Assessment</h4>
            <ul class="<?= $flexListClasses ?>">
                <li><span>Theory</span> <span>40%</span></li>
                <li><span>Application</span> <span>60%</span></li>
                <li class="total-row"><span>Total</span> <span>100%</span></li>
            </ul>
        </article>

        <!-- Section C -->
        <article id="entry-requirements" class="<?= $policyCardClasses ?> [animation-delay:0.3s]">    
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">fact_check</span>
            <h2 class="<?= $policyHeadingClasses ?>">C. Entry Requirements for the Program</h2> 
            
            <h3>Admission Procedure</h3>
            <ol>
                <li>The applicant must first take and pass the Entrance Examination.</li>
                <li>If the applicant passes the examination, he/she then fills out two (2) copies of the Application for admission form and submit the same to the enrolling officer with the respective requirements.</li>
            </ol>
            <p><em>* Follow the procedures for enrollment prescribed by the Enrolling Officer.</em></p>

            <h3>Requirements</h3>
            
            <h4>For Freshmen:</h4>
            <ol type="a" class="!list-[lower-alpha]">
                <li>Original copy of form 138 (High School Report Card) with General Average of not Lower than 80%.</li>
                <li>Photocopy of High School Diploma</li>
                <li>Certificate of Good Moral Character</li>
                <li>Two (2) pieces 2x2 colored pictures with white background and name tag.</li>
                <li>One (1) piece 1x1 colored picture with white background</li>
                <li>Photocopy of Birth Certificate From NSO/PSA</li>
            </ol>

            <h4>For Transferees:</h4>
            <ol type="a" class="!list-[lower-alpha]">
                <li>Official Transcript of Record</li>
                <li>Certificate of Good Moral Character</li>
                <li>Two (2) pieces 1x1 colored pictures with white background and name tag</li>
                <li>One (1) piece 1x1 colored picture with white background.</li>
                <li>Honorable Dismissal</li>
                <li>Photocopy of Birth certificate From (NSO/PSA)</li>
            </ol>

            <h4>For Re-Admission (Exempted from requirement No. 1):</h4>
            <ol type="a" class="!list-[lower-alpha]">
                <li>Settle all outstanding back accounts to the Treasurer’s Office.</li>
                <li>Secure and submit a duly accomplished Clearance Form to the Registrar.</li>
            </ol>

            <div class="mt-7 py-[1.15rem] px-[1.35rem] rounded-xl bg-indigo-600/8 dark:bg-indigo-500/15 border border-indigo-600/20 dark:border-indigo-500/30 flex items-center justify-between flex-wrap gap-4">
                <div>
                    <strong class="block text-base text-slate-900 dark:text-slate-50">Ready to submit your application?</strong>
                    <span class="text-[0.88rem] text-slate-500 dark:text-slate-400">Fill out the online enrollment form and track your Registrar receipt or requirements status.</span>
                </div>
                <div class="flex items-center flex-wrap gap-[0.65rem]">
                    <a href="enroll-status.php" class="inline-flex items-center gap-[0.45rem] py-[0.62rem] px-[1.2rem] rounded-full bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-50 border border-slate-200/80 dark:border-white/8 no-underline text-[0.88rem] font-semibold">
                        <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                        Check Status &amp; Receipt
                    </a>
                    <a href="enroll.php" class="inline-flex items-center gap-[0.45rem] py-[0.65rem] px-[1.35rem] rounded-full bg-linear-135 from-orange-600 to-amber-500 text-white no-underline text-[0.9rem] font-bold shadow-[0_6px_16px_-4px_rgba(234,88,12,0.4)]">
                        <span class="material-symbols-outlined text-[18px]">how_to_reg</span>
                        Enroll Now
                    </a>
                </div>
            </div>
        </article>

        <!-- Section D -->
        <article id="attendance-rules" class="<?= $policyCardClasses ?> [animation-delay:0.4s]">        
            <span class="material-symbols-outlined edtec-card-watermark" aria-hidden="true">event_available</span>
            <h2 class="<?= $policyHeadingClasses ?>">D. Rules on Attendance</h2>  
            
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
