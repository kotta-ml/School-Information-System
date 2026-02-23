<?php $__env->startSection('title', 'Dashboard — School Information System'); ?>

<?php $__env->startSection('page-title'); ?>
    <h2>Dashboard</h2>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>


<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Total Students</span>
            <div class="stat-icon blue">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                    <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2"/>
                    <path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75M21 21v-2a4 4 0 0 0-3-3.87" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
        <div class="stat-value">1,284</div>
        <div class="stat-meta"><span>+12</span> new this month</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Teachers</span>
            <div class="stat-icon green">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                    <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="2"/>
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
        <div class="stat-value">64</div>
        <div class="stat-meta">Across <span>12</span> departments</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <span class="stat-label">Classes Today</span>
            <div class="stat-icon amber">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                    <rect x="3" y="4" width="18" height="18" rx="2" stroke="currentColor" stroke-width="2"/>
                    <path d="M16 2v4M8 2v4M3 10h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
        </div>
        <div class="stat-value">48</div>
        <div class="stat-meta"><span>3</span> cancelled, <span>2</span> rescheduled</div>
    </div>
</div>


<div class="dashboard-widgets">

    <div class="card card-body dashboard-widget-card">
        <div class="section-title" style="margin-bottom:14px;">Quick Actions</div>
        <div class="quick-actions-list">
            <a href="<?php echo e(route('students.create')); ?>" class="btn btn-primary" style="justify-content:center;">+ Add New User</a>
            <a href="<?php echo e(route('grades.index')); ?>" class="btn btn-outline" style="justify-content:center;">Manage Users</a>
            <a href="<?php echo e(route('enrollment.index')); ?>" class="btn btn-outline" style="justify-content:center;">Manage Information</a>
        </div>
    </div>

    <div class="card card-body dashboard-widget-card">
        <div class="section-title" style="margin-bottom:14px;">Upcoming Events</div>
        <div class="events-scroll">
            <?php $__currentLoopData = [
                ['Mar 28','Final Exams Begin','amber'],
                ['Apr 02','Grade Submission Deadline','red'],
                ['Apr 10','Enrollment Opening – SY 25-26','blue'],
                ['Apr 15','Moving Up Ceremony','green'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ev): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="event-item">
                <div class="event-date-badge <?php echo e($ev[2]); ?>">
                    <?php echo e(explode(' ',$ev[0])[0]); ?><br><?php echo e(explode(' ',$ev[0])[1]); ?>

                </div>
                <span class="event-label"><?php echo e($ev[1]); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\waine\Desktop\School-Information-System\resources\views/dashboard.blade.php ENDPATH**/ ?>