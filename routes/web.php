<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicController;

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'home'])->name('public.home');
Route::get('/about', [PublicController::class, 'about'])->name('public.about');
Route::get('/teachers', [PublicController::class, 'teachers'])->name('public.teachers');
Route::get('/gallery', [PublicController::class, 'gallery'])->name('public.gallery');
Route::get('/gallery/{gallery}', [PublicController::class, 'galleryShow'])->name('public.gallery.show');
Route::get('/notices', [PublicController::class, 'notices'])->name('public.notices');
Route::get('/notices/{notice}', [PublicController::class, 'noticeShow'])->name('public.notice.show');
Route::get('/news', [PublicController::class, 'notices'])->name('public.news');
Route::get('/news/{notice}', [PublicController::class, 'noticeShow'])->name('public.news.show');
Route::get('/events', [PublicController::class, 'events'])->name('public.events');
Route::get('/achievements', [PublicController::class, 'achievements'])->name('public.achievements');
Route::get('/admission', [PublicController::class, 'admissionForm'])->name('public.admission');
Route::post('/admission', [PublicController::class, 'admissionStore'])->name('public.admission.store');
Route::get('/admission/status', [PublicController::class, 'admissionStatus'])->name('public.admission.status');
Route::post('/admission/status', [PublicController::class, 'admissionStatusCheck'])->name('public.admission.status.check');
Route::get('/result-check', [PublicController::class, 'resultCheck'])->name('public.result-check');
Route::post('/result-check', [PublicController::class, 'resultCheckSubmit'])->name('public.result-check.submit');
Route::get('/contact', [PublicController::class, 'contact'])->name('public.contact');
Route::post('/contact', [PublicController::class, 'contactStore'])->name('public.contact.store');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:super-admin|admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // Students
        Route::get('students/promote', [\App\Http\Controllers\Admin\StudentController::class, 'promote'])->name('students.promote');
        Route::post('students/promote', [\App\Http\Controllers\Admin\StudentController::class, 'processPromotion'])->name('students.promote.process');
        Route::resource('students', \App\Http\Controllers\Admin\StudentController::class);

        // Teachers
        Route::get('teachers/assign-subjects', [\App\Http\Controllers\Admin\TeacherController::class, 'assignSubjects'])->name('teachers.assignments');
        Route::post('teachers/assign-subjects', [\App\Http\Controllers\Admin\TeacherController::class, 'storeAssignment'])->name('teachers.assignments.store');
        Route::delete('teacher-assignments/{assignment}', [\App\Http\Controllers\Admin\TeacherController::class, 'destroyAssignment'])->name('teachers.assignments.destroy');
        Route::resource('teachers', \App\Http\Controllers\Admin\TeacherController::class);

        // Classes, Sections, Subjects
        Route::get('classes', [\App\Http\Controllers\Admin\ClassController::class, 'index'])->name('classes.index');
        Route::post('classes', [\App\Http\Controllers\Admin\ClassController::class, 'store'])->name('classes.store');
        Route::delete('classes/{classRoom}', [\App\Http\Controllers\Admin\ClassController::class, 'destroy'])->name('classes.destroy');
        Route::post('sections', [\App\Http\Controllers\Admin\ClassController::class, 'storeSection'])->name('sections.store');
        Route::delete('sections/{section}', [\App\Http\Controllers\Admin\ClassController::class, 'destroySection'])->name('sections.destroy');
        // Subjects (dedicated controller)
        Route::resource('subjects', \App\Http\Controllers\Admin\SubjectController::class);

        Route::get('academic-years', [\App\Http\Controllers\Admin\ClassController::class, 'academicYears'])->name('academic-years.index');
        Route::post('academic-years', [\App\Http\Controllers\Admin\ClassController::class, 'storeAcademicYear'])->name('academic-years.store');
        Route::delete('academic-years/{academicYear}', [\App\Http\Controllers\Admin\ClassController::class, 'destroyAcademicYear'])->name('academic-years.destroy');
        Route::post('class-subjects', [\App\Http\Controllers\Admin\ClassController::class, 'storeClassSubject'])->name('class-subjects.store');
        Route::delete('class-subjects/{classRoom}/{subject}', [\App\Http\Controllers\Admin\ClassController::class, 'destroyClassSubject'])->name('class-subjects.destroy');
        Route::get('api/sections/{classRoom}', [\App\Http\Controllers\Admin\ClassController::class, 'getSections'])->name('api.sections');

        // Exams
        Route::get('exams', [\App\Http\Controllers\Admin\ExamController::class, 'index'])->name('exams.index');
        Route::get('exams/create', [\App\Http\Controllers\Admin\ExamController::class, 'create'])->name('exams.create');
        Route::post('exams', [\App\Http\Controllers\Admin\ExamController::class, 'store'])->name('exams.store');
        Route::get('exams/{exam}', [\App\Http\Controllers\Admin\ExamController::class, 'schedules'])->name('exams.show');
        Route::post('exams/{exam}/schedules', [\App\Http\Controllers\Admin\ExamController::class, 'storeSchedule'])->name('exams.schedules.store');
        Route::delete('exam-schedules/{schedule}', [\App\Http\Controllers\Admin\ExamController::class, 'destroySchedule'])->name('exams.schedules.destroy');
        Route::patch('exams/{exam}/status', [\App\Http\Controllers\Admin\ExamController::class, 'updateStatus'])->name('exams.status');
        Route::get('exam-types', [\App\Http\Controllers\Admin\ExamController::class, 'types'])->name('exam-types.index');
        Route::post('exam-types', [\App\Http\Controllers\Admin\ExamController::class, 'storeType'])->name('exam-types.store');
        Route::delete('exam-types/{examType}', [\App\Http\Controllers\Admin\ExamController::class, 'destroyType'])->name('exam-types.destroy');

        // Results
        Route::get('results', [\App\Http\Controllers\Admin\ResultController::class, 'index'])->name('results.index');
        Route::get('results/review/{exam}', [\App\Http\Controllers\Admin\ResultController::class, 'review'])->name('results.review');
        Route::post('results/generate/{exam}', [\App\Http\Controllers\Admin\ResultController::class, 'generate'])->name('results.generate');
        Route::post('results/publish/{exam}', [\App\Http\Controllers\Admin\ResultController::class, 'publish'])->name('results.publish');
        Route::get('results/marksheet/{student}/{exam}', [\App\Http\Controllers\Admin\ResultController::class, 'marksheet'])->name('results.marksheet');
        Route::get('results/marksheet/{student}/{exam}/download', [\App\Http\Controllers\Admin\ResultController::class, 'downloadMarksheet'])->name('results.marksheet.download');

        // Attendance
        Route::get('attendance', [\App\Http\Controllers\Admin\AttendanceController::class, 'studentAttendance'])->name('attendance.index');
        Route::post('attendance', [\App\Http\Controllers\Admin\AttendanceController::class, 'storeStudentAttendance'])->name('attendance.store');
        Route::get('attendance/teacher', [\App\Http\Controllers\Admin\AttendanceController::class, 'teacherAttendance'])->name('attendance.teacher');
        Route::post('attendance/teacher', [\App\Http\Controllers\Admin\AttendanceController::class, 'storeTeacherAttendance'])->name('attendance.teacher.store');

        // Fees
        Route::get('fees/categories', [\App\Http\Controllers\Admin\FeeController::class, 'categories'])->name('fees.categories');
        Route::post('fees/categories', [\App\Http\Controllers\Admin\FeeController::class, 'storeCategory'])->name('fees.categories.store');
        Route::get('fees/structures', [\App\Http\Controllers\Admin\FeeController::class, 'structures'])->name('fees.structures');
        Route::post('fees/structures', [\App\Http\Controllers\Admin\FeeController::class, 'storeStructure'])->name('fees.structures.store');
        Route::get('fees/generate-invoices', [\App\Http\Controllers\Admin\FeeController::class, 'generateInvoices'])->name('fees.generate-invoices');
        Route::post('fees/generate-invoices', [\App\Http\Controllers\Admin\FeeController::class, 'generateInvoices'])->name('fees.generate-invoices.post');
        Route::get('fees/invoices', [\App\Http\Controllers\Admin\FeeController::class, 'invoices'])->name('fees.invoices');
        Route::get('fees/invoices/{invoice}', [\App\Http\Controllers\Admin\FeeController::class, 'collectPayment'])->name('fees.invoices.show');
        Route::post('fees/invoices/{invoice}/pay', [\App\Http\Controllers\Admin\FeeController::class, 'storePayment'])->name('fees.invoices.pay');
        Route::get('fees/reports', [\App\Http\Controllers\Admin\FeeController::class, 'feeReports'])->name('fees.reports');

        // Payroll
        Route::get('payroll', [\App\Http\Controllers\Admin\PayrollController::class, 'index'])->name('payroll.index');
        Route::get('payroll/create', [\App\Http\Controllers\Admin\PayrollController::class, 'create'])->name('payroll.create');
        Route::get('payroll/salary-grades', [\App\Http\Controllers\Admin\PayrollController::class, 'salaryGrades'])->name('payroll.salary-grades');
        Route::post('payroll/salary-grades', [\App\Http\Controllers\Admin\PayrollController::class, 'storeSalaryGrade'])->name('payroll.salary-grades.store');
        Route::post('payroll/generate', [\App\Http\Controllers\Admin\PayrollController::class, 'generate'])->name('payroll.generate');
        Route::post('payroll/{payroll}/pay', [\App\Http\Controllers\Admin\PayrollController::class, 'markPaid'])->name('payroll.pay');
        Route::get('payroll/{payroll}/payslip', [\App\Http\Controllers\Admin\PayrollController::class, 'downloadPayslip'])->name('payroll.payslip');

        // Admissions
        Route::get('admissions', [\App\Http\Controllers\Admin\AdmissionController::class, 'index'])->name('admissions.index');
        Route::get('admissions/{admission}', [\App\Http\Controllers\Admin\AdmissionController::class, 'show'])->name('admissions.show');
        Route::post('admissions/{admission}/approve', [\App\Http\Controllers\Admin\AdmissionController::class, 'approve'])->name('admissions.approve');
        Route::post('admissions/{admission}/reject', [\App\Http\Controllers\Admin\AdmissionController::class, 'reject'])->name('admissions.reject');

        // Notices
        Route::resource('notices', \App\Http\Controllers\Admin\NoticeController::class);

        // Gallery
        Route::resource('galleries', \App\Http\Controllers\Admin\GalleryController::class);
        Route::post('galleries/{gallery}/images', [\App\Http\Controllers\Admin\GalleryController::class, 'storeImages'])->name('galleries.images.upload');
        Route::delete('gallery-images/{image}', [\App\Http\Controllers\Admin\GalleryController::class, 'destroyImage'])->name('galleries.images.destroy');

        // Online Exams
        Route::get('online-exams', [\App\Http\Controllers\Admin\OnlineExamController::class, 'index'])->name('online-exams.index');
        Route::get('online-exams/create', [\App\Http\Controllers\Admin\OnlineExamController::class, 'create'])->name('online-exams.create');
        Route::post('online-exams', [\App\Http\Controllers\Admin\OnlineExamController::class, 'store'])->name('online-exams.store');
        Route::get('online-exams/{exam}/edit', [\App\Http\Controllers\Admin\OnlineExamController::class, 'edit'])->name('online-exams.edit');
        Route::put('online-exams/{exam}', [\App\Http\Controllers\Admin\OnlineExamController::class, 'update'])->name('online-exams.update');
        Route::delete('online-exams/{exam}', [\App\Http\Controllers\Admin\OnlineExamController::class, 'destroy'])->name('online-exams.destroy');
        Route::get('online-exams/{exam}', [\App\Http\Controllers\Admin\OnlineExamController::class, 'questions'])->name('online-exams.show');
        Route::post('online-exams/{exam}/questions', [\App\Http\Controllers\Admin\OnlineExamController::class, 'storeQuestion'])->name('online-exams.questions.store');
        Route::delete('online-exam-questions/{question}', [\App\Http\Controllers\Admin\OnlineExamController::class, 'destroyQuestion'])->name('online-exams.questions.destroy');
        Route::patch('online-exams/{exam}/publish', [\App\Http\Controllers\Admin\OnlineExamController::class, 'publish'])->name('online-exams.publish');
        Route::get('online-exams/{exam}/results', [\App\Http\Controllers\Admin\OnlineExamController::class, 'results'])->name('online-exams.results');

        // Library
        Route::resource('library', \App\Http\Controllers\Admin\LibraryController::class)->parameters(['library' => 'book']);
        Route::get('library-borrows', [\App\Http\Controllers\Admin\LibraryController::class, 'borrows'])->name('library.borrows');
        Route::post('library-borrows', [\App\Http\Controllers\Admin\LibraryController::class, 'issueBorrow'])->name('library.borrows.store');
        Route::post('library-borrows/{borrow}/return', [\App\Http\Controllers\Admin\LibraryController::class, 'returnBook'])->name('library.borrows.return');

        // Transport
        Route::get('transport/routes', [\App\Http\Controllers\Admin\TransportController::class, 'routes'])->name('transport.routes');
        Route::post('transport/routes', [\App\Http\Controllers\Admin\TransportController::class, 'storeRoute'])->name('transport.routes.store');
        Route::delete('transport/routes/{route}', [\App\Http\Controllers\Admin\TransportController::class, 'destroyRoute'])->name('transport.routes.destroy');
        Route::get('transport/assignments', [\App\Http\Controllers\Admin\TransportController::class, 'assignments'])->name('transport.assignments');
        Route::post('transport/assignments', [\App\Http\Controllers\Admin\TransportController::class, 'storeAssignment'])->name('transport.assignments.store');
        Route::delete('transport/assignments/{transport}', [\App\Http\Controllers\Admin\TransportController::class, 'destroyAssignment'])->name('transport.assignments.destroy');

        // Assignments
        Route::resource('assignments', \App\Http\Controllers\Admin\AssignmentController::class);
        Route::get('assignments/{assignment}/submissions', [\App\Http\Controllers\Admin\AssignmentController::class, 'submissions'])->name('assignments.submissions');
        Route::post('assignment-submissions/{submission}/grade', [\App\Http\Controllers\Admin\AssignmentController::class, 'gradeSubmission'])->name('assignments.submissions.grade');

        // Discipline
        Route::resource('discipline', \App\Http\Controllers\Admin\DisciplineController::class)->parameters(['discipline' => 'record']);

        // Certificates
        Route::get('certificates', [\App\Http\Controllers\Admin\CertificateController::class, 'index'])->name('certificates.index');
        Route::get('certificates/create', [\App\Http\Controllers\Admin\CertificateController::class, 'create'])->name('certificates.create');
        Route::post('certificates', [\App\Http\Controllers\Admin\CertificateController::class, 'store'])->name('certificates.store');
        Route::get('certificates/{certificate}/download', [\App\Http\Controllers\Admin\CertificateController::class, 'download'])->name('certificates.download');
        Route::delete('certificates/{certificate}', [\App\Http\Controllers\Admin\CertificateController::class, 'destroy'])->name('certificates.destroy');

        // ID Cards
        Route::get('id-cards', [\App\Http\Controllers\Admin\IdCardController::class, 'index'])->name('id-cards.index');
        Route::get('id-cards/generate-student', [\App\Http\Controllers\Admin\IdCardController::class, 'generateStudent'])->name('id-cards.generate-student');
        Route::get('id-cards/download-student', [\App\Http\Controllers\Admin\IdCardController::class, 'downloadStudent'])->name('id-cards.download-student');
        Route::get('id-cards/generate-teacher', [\App\Http\Controllers\Admin\IdCardController::class, 'generateTeacher'])->name('id-cards.generate-teacher');
        Route::get('id-cards/download-teacher', [\App\Http\Controllers\Admin\IdCardController::class, 'downloadTeacher'])->name('id-cards.download-teacher');

        // Routine
        Route::get('routine', [\App\Http\Controllers\Admin\RoutineController::class, 'index'])->name('routine.index');
        Route::get('routine/create', [\App\Http\Controllers\Admin\RoutineController::class, 'create'])->name('routine.create');
        Route::post('routine', [\App\Http\Controllers\Admin\RoutineController::class, 'store'])->name('routine.store');
        Route::delete('routine/{routine}', [\App\Http\Controllers\Admin\RoutineController::class, 'destroy'])->name('routine.destroy');

        // Reports
        Route::get('reports', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
        Route::get('reports/attendance', [\App\Http\Controllers\Admin\ReportController::class, 'attendance'])->name('reports.attendance');
        Route::get('reports/fee-collection', [\App\Http\Controllers\Admin\ReportController::class, 'feeCollection'])->name('reports.fee-collection');
        Route::get('reports/fee-due', [\App\Http\Controllers\Admin\ReportController::class, 'feeDue'])->name('reports.fee-due');
        Route::get('reports/exam-result', [\App\Http\Controllers\Admin\ReportController::class, 'examResult'])->name('reports.exam-result');
        Route::get('reports/student-progress', [\App\Http\Controllers\Admin\ReportController::class, 'studentProgress'])->name('reports.student-progress');
        Route::get('reports/class-strength', [\App\Http\Controllers\Admin\ReportController::class, 'classStrength'])->name('reports.class-strength');

        // Settings
        Route::get('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('settings.index');
        Route::put('settings', [\App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('settings.update');

        // SMS
        Route::get('sms', [\App\Http\Controllers\Admin\SmsController::class, 'index'])->name('sms.index');
        Route::post('sms', [\App\Http\Controllers\Admin\SmsController::class, 'send'])->name('sms.send');
    });

/*
|--------------------------------------------------------------------------
| Teacher Panel Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Teacher\DashboardController::class, 'index'])->name('dashboard');

        // Attendance
        Route::get('attendance', [\App\Http\Controllers\Teacher\AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('attendance', [\App\Http\Controllers\Teacher\AttendanceController::class, 'store'])->name('attendance.store');

        // Marks
        Route::get('marks', [\App\Http\Controllers\Teacher\MarkController::class, 'index'])->name('marks.index');
        Route::get('marks/entry', [\App\Http\Controllers\Teacher\MarkController::class, 'entry'])->name('marks.entry');
        Route::post('marks', [\App\Http\Controllers\Teacher\MarkController::class, 'store'])->name('marks.store');

        // Assignments
        Route::resource('assignments', \App\Http\Controllers\Teacher\AssignmentController::class)->except(['edit', 'update']);
        Route::get('assignments/{assignment}/submissions', [\App\Http\Controllers\Teacher\AssignmentController::class, 'submissions'])->name('assignments.submissions');
        Route::post('assignment-submissions/{submission}/grade', [\App\Http\Controllers\Teacher\AssignmentController::class, 'grade'])->name('assignments.submissions.grade');

        // Online Exams
        Route::resource('online-exams', \App\Http\Controllers\Teacher\OnlineExamController::class)->except(['edit', 'update', 'show']);
        Route::get('online-exams/{exam}/questions', [\App\Http\Controllers\Teacher\OnlineExamController::class, 'questions'])->name('online-exams.questions');
        Route::post('online-exams/{exam}/questions', [\App\Http\Controllers\Teacher\OnlineExamController::class, 'storeQuestion'])->name('online-exams.questions.store');
        Route::get('online-exams/{exam}/results', [\App\Http\Controllers\Teacher\OnlineExamController::class, 'results'])->name('online-exams.results');

        // Routine
        Route::get('routine', [\App\Http\Controllers\Teacher\RoutineController::class, 'index'])->name('routine.index');

        // Notices
        Route::get('notices', [\App\Http\Controllers\Teacher\NoticeController::class, 'index'])->name('notices.index');
        Route::get('notices/{notice}', [\App\Http\Controllers\Teacher\NoticeController::class, 'show'])->name('notices.show');

        // Profile
        Route::get('profile', [\App\Http\Controllers\Teacher\ProfileController::class, 'index'])->name('profile');
        Route::put('profile', [\App\Http\Controllers\Teacher\ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [\App\Http\Controllers\Teacher\ProfileController::class, 'updatePassword'])->name('profile.password');
    });

/*
|--------------------------------------------------------------------------
| Student Panel Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Student\DashboardController::class, 'index'])->name('dashboard');

        // Results
        Route::get('results', [\App\Http\Controllers\Student\ResultController::class, 'index'])->name('results.index');
        Route::get('results/{result}', [\App\Http\Controllers\Student\ResultController::class, 'show'])->name('results.show');
        Route::get('results/{result}/download', [\App\Http\Controllers\Student\ResultController::class, 'downloadMarksheet'])->name('results.download');

        // Attendance
        Route::get('attendance', [\App\Http\Controllers\Student\AttendanceController::class, 'index'])->name('attendance.index');

        // Fees
        Route::get('fees', [\App\Http\Controllers\Student\FeeController::class, 'index'])->name('fees.index');
        Route::get('fees/{invoice}', [\App\Http\Controllers\Student\FeeController::class, 'show'])->name('fees.show');
        Route::get('fees/{invoice}/receipt', [\App\Http\Controllers\Student\FeeController::class, 'receipt'])->name('fees.receipt');

        // Assignments
        Route::get('assignments', [\App\Http\Controllers\Student\AssignmentController::class, 'index'])->name('assignments.index');
        Route::get('assignments/{assignment}', [\App\Http\Controllers\Student\AssignmentController::class, 'show'])->name('assignments.show');
        Route::post('assignments/{assignment}/submit', [\App\Http\Controllers\Student\AssignmentController::class, 'submit'])->name('assignments.submit');

        // Online Exams
        Route::get('online-exams', [\App\Http\Controllers\Student\OnlineExamController::class, 'index'])->name('online-exams.index');
        Route::get('online-exams/{exam}/take', [\App\Http\Controllers\Student\OnlineExamController::class, 'take'])->name('online-exams.take');
        Route::post('online-exams/{exam}/submit', [\App\Http\Controllers\Student\OnlineExamController::class, 'submit'])->name('online-exams.submit');
        Route::get('online-exams/{exam}/result', [\App\Http\Controllers\Student\OnlineExamController::class, 'result'])->name('online-exams.result');

        // Routine
        Route::get('routine', [\App\Http\Controllers\Student\RoutineController::class, 'index'])->name('routine.index');

        // Library
        Route::get('library', [\App\Http\Controllers\Student\LibraryController::class, 'index'])->name('library.index');

        // Notices
        Route::get('notices', [\App\Http\Controllers\Student\NoticeController::class, 'index'])->name('notices.index');
        Route::get('notices/{notice}', [\App\Http\Controllers\Student\NoticeController::class, 'show'])->name('notices.show');

        // Profile
        Route::get('profile', [\App\Http\Controllers\Student\ProfileController::class, 'index'])->name('profile');
        Route::put('profile', [\App\Http\Controllers\Student\ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [\App\Http\Controllers\Student\ProfileController::class, 'updatePassword'])->name('profile.password');
    });

/*
|--------------------------------------------------------------------------
| Guardian Panel Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'active', 'role:guardian'])
    ->prefix('guardian')
    ->name('guardian.')
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Guardian\DashboardController::class, 'index'])->name('dashboard');

        // Child details
        Route::get('children/{student}/results', [\App\Http\Controllers\Guardian\ChildController::class, 'results'])->name('children.results');
        Route::get('children/{student}/results/{result}', [\App\Http\Controllers\Guardian\ChildController::class, 'marksheet'])->name('children.marksheet');
        Route::get('children/{student}/results/{result}/download', [\App\Http\Controllers\Guardian\ChildController::class, 'downloadMarksheet'])->name('children.marksheet.download');
        Route::get('children/{student}/attendance', [\App\Http\Controllers\Guardian\ChildController::class, 'attendance'])->name('children.attendance');
        Route::get('children/{student}/fees', [\App\Http\Controllers\Guardian\ChildController::class, 'fees'])->name('children.fees');

        // Notices
        Route::get('notices', [\App\Http\Controllers\Guardian\NoticeController::class, 'index'])->name('notices.index');
        Route::get('notices/{notice}', [\App\Http\Controllers\Guardian\NoticeController::class, 'show'])->name('notices.show');

        // Profile
        Route::get('profile', [\App\Http\Controllers\Guardian\ProfileController::class, 'index'])->name('profile');
        Route::put('profile', [\App\Http\Controllers\Guardian\ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/password', [\App\Http\Controllers\Guardian\ProfileController::class, 'updatePassword'])->name('profile.password');
    });
