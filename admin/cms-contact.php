<?php
    $contactLabelClasses = "text-sm font-semibold text-slate-900 dark:text-slate-50";
    $contactInputClasses = "w-full py-[0.625rem] px-[0.875rem] border border-slate-200 dark:border-white/14 rounded-md font-sans text-sm text-slate-900 dark:text-slate-50 bg-white dark:bg-slate-950 box-border transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] focus:outline-none focus:border-blue-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.15)]";
?>

<section id="manage-contact" class="dashboard-section hidden opacity-0 translate-y-2.5 transition-[opacity,transform] duration-300 ease-in-out [&.active]:block [&.active]:opacity-100 [&.active]:translate-none [&.active]:animate-dash-reveal">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-50 m-0">Manage Contact Information</h2>
    </div>
    
    <div class="font-sans bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-[10px] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] overflow-hidden">
        <div class="py-5 px-6 border-b border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-slate-800 text-lg font-semibold text-slate-900 dark:text-slate-50 m-0">Static Structural Component Controls</div>

        <form action="dashboard.php" method="POST" enctype="multipart/form-data" class="p-6 flex flex-col gap-8 max-[768px]:gap-6 max-[768px]:p-4">
            <input type="hidden" name="action" value="update_contact_cms">
            
            <div class="flex flex-col gap-5">
                <h1 class="text-lg font-semibold text-blue-600 dark:text-indigo-300 mt-0 mb-4 pb-2 border-b border-slate-200 dark:border-white/10">Contact Information Section</h1>

                <div class="flex flex-col gap-2">
                    <label for="org_name" class="<?= $contactLabelClasses ?>">Organization Name</label>
                    <input type="text" id="org_name" name="org_name" class="<?= $contactInputClasses ?>" required value="<?= htmlspecialchars($contactData['org_name'] ?? '') ?>">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="org_address" class="<?= $contactLabelClasses ?>">Address</label>
                    <input type="text" id="org_address" name="org_address" class="<?= $contactInputClasses ?>" required value="<?= htmlspecialchars($contactData['org_address'] ?? '') ?>">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="org_email" class="<?= $contactLabelClasses ?>">Email</label>
                    <input type="email" id="org_email" name="org_email" class="<?= $contactInputClasses ?>" required value="<?= htmlspecialchars($contactData['org_email'] ?? '') ?>">
                </div>

                <!-- Grouping the contact numbers in a 2-column grid for better desktop layout -->
                <div class="grid grid-cols-2 gap-6 items-start max-[768px]:grid-cols-1">
                    <div class="flex flex-col gap-2">
                        <label for="org_contact_number_globe" class="<?= $contactLabelClasses ?>">Contact Number Globe</label>
                        <input type="text" id="org_contact_number_globe" name="org_contact_number_globe" class="<?= $contactInputClasses ?>" required value="<?= htmlspecialchars($contactData['org_contact_number_globe'] ?? '') ?>">
                    </div>
                    
                    <div class="flex flex-col gap-2">
                        <label for="org_contact_number_smart" class="<?= $contactLabelClasses ?>">Contact Number Smart</label>
                        <input type="text" id="org_contact_number_smart" name="org_contact_number_smart" class="<?= $contactInputClasses ?>" required value="<?= htmlspecialchars($contactData['org_contact_number_smart'] ?? '') ?>">
                    </div>
                </div>
            </div>

            <!-- Styled matching the submit button container in cms-about.php -->
            <div class="text-right mt-2.5 border-t border-slate-200 dark:border-white/10 pt-6">
                <button type="submit" class="inline-flex items-center justify-center py-[0.625rem] px-6 border-0 bg-blue-600 dark:bg-indigo-500 text-white font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] hover:bg-blue-700 dark:hover:bg-indigo-400 hover:-translate-y-px">Update Contact Fields</button>
            </div>
        </form>
    </div>

</section>