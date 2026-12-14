<?php
    $footerCmsLabel = "text-sm font-semibold text-slate-900 dark:text-slate-50";
    $footerCmsInput = "w-full py-[0.625rem] px-[0.875rem] border border-slate-200 dark:border-white/14 rounded-md font-sans text-sm text-slate-900 dark:text-slate-50 bg-white dark:bg-slate-950 box-border transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] focus:outline-none focus:border-blue-600 dark:focus:border-indigo-500 focus:shadow-[0_0_0_3px_rgba(37,99,235,0.15)]";
?>

<section id="manage-footer" class="dashboard-section hidden opacity-0 translate-y-2.5 transition-[opacity,transform] duration-300 ease-in-out [&.active]:block [&.active]:opacity-100 [&.active]:translate-none [&.active]:animate-dash-reveal">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900 dark:text-slate-50 m-0">Manage Footer Content</h2>
    </div>
    
    <div class="font-sans bg-white dark:bg-slate-900 border border-slate-200 dark:border-white/10 rounded-[10px] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] overflow-hidden">
        <div class="py-5 px-6 border-b border-slate-200 dark:border-white/10 bg-slate-50 dark:bg-slate-800 text-lg font-semibold text-slate-900 dark:text-slate-50 m-0">Global Footer Component Layout Configurations</div>
        <form action="dashboard.php?tab=manage-footer" method="POST" class="p-6 flex flex-col gap-8 max-[768px]:gap-6 max-[768px]:p-4">
            <input type="hidden" name="action" value="update_footer_cms">
            
            <div class="flex flex-col gap-5">
                <h1 class="text-lg font-semibold text-blue-600 dark:text-indigo-300 mt-0 mb-4 pb-2 border-b border-slate-200 dark:border-white/10">Footer Branding &amp; Context</h1>

                <div class="grid grid-cols-2 gap-6 items-start max-[768px]:grid-cols-1">
                    <div class="flex flex-col gap-2">
                        <label for="blog_name" class="<?= $footerCmsLabel ?>">Website Branding / Academy Identity Name</label>
                        <input type="text" id="blog_name" name="blog_name" class="<?= $footerCmsInput ?>" value="<?= htmlspecialchars($footerData['blog_name'] ?? 'EDTEC') ?>" required placeholder="e.g., EDTEC">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="footer_text" class="<?= $footerCmsLabel ?>">Footer Copyright Notice Text</label>
                        <input type="text" id="footer_text" name="footer_text" class="<?= $footerCmsInput ?>" value="<?= htmlspecialchars($footerData['footer_text'] ?? 'All rights reserved.') ?>" required placeholder="e.g., All rights reserved.">
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-5">
                <h1 class="text-lg font-semibold text-blue-600 dark:text-indigo-300 mt-0 mb-4 pb-2 border-b border-slate-200 dark:border-white/10">Social Media Links</h1>

                <div class="grid grid-cols-2 gap-6 items-start max-[768px]:grid-cols-1">
                    <div class="flex flex-col gap-2">
                        <label for="social_facebook" class="<?= $footerCmsLabel ?>">Facebook URL</label>
                        <input type="text" id="social_facebook" name="socials[facebook]" class="<?= $footerCmsInput ?>" value="<?= htmlspecialchars($footerData['socials']['facebook'] ?? '') ?>" placeholder="https://facebook.com/yourpage">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="social_youtube" class="<?= $footerCmsLabel ?>">YouTube URL</label>
                        <input type="text" id="social_youtube" name="socials[youtube]" class="<?= $footerCmsInput ?>" value="<?= htmlspecialchars($footerData['socials']['youtube'] ?? '') ?>" placeholder="https://youtube.com/@yourchannel">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="social_instagram" class="<?= $footerCmsLabel ?>">Instagram URL</label>
                        <input type="text" id="social_instagram" name="socials[instagram]" class="<?= $footerCmsInput ?>" value="<?= htmlspecialchars($footerData['socials']['instagram'] ?? '') ?>" placeholder="https://instagram.com/yourhandle">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="social_twitter" class="<?= $footerCmsLabel ?>">Twitter / X URL</label>
                        <input type="text" id="social_twitter" name="socials[twitter]" class="<?= $footerCmsInput ?>" value="<?= htmlspecialchars($footerData['socials']['twitter'] ?? '') ?>" placeholder="https://twitter.com/yourhandle">
                    </div>
                </div>
                <span class="text-[0.78rem] text-slate-500 dark:text-slate-400">Leave blank to use default platform links. Contact details in the footer synchronize automatically from the Contact Us tab.</span>
            </div>

            <!-- Standardized Action Container -->
            <div class="text-right mt-2.5 border-t border-slate-200 dark:border-white/10 pt-6">
                <button type="submit" class="inline-flex items-center justify-center py-[0.625rem] px-6 border-0 bg-blue-600 dark:bg-indigo-500 text-white font-sans text-sm font-semibold rounded-md cursor-pointer transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)] shadow-[0_1px_2px_0_rgba(0,0,0,0.05)] hover:bg-blue-700 dark:hover:bg-indigo-400 hover:-translate-y-px">Update Footer Configuration</button>
            </div>
        </form>
    </div>

</section>
