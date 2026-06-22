<?php
// Helper to inject active class styling based on current page
function isActive($pageName, $currentPage) {
    return $pageName === $currentPage 
        ? 'bg-[#284128] text-white shadows-lg shadow-[#284128]/20 font-medium' 
        : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900';
}
// Automatically defaults to hero-section if no context is provided
$current_page = $current_page ?? 'hero-section'; 
?>

<!-- Left Navigation Sidebar -->
<aside class="fixed inset-y-0 left-0 z-30 w-64 pt-16 bg-white border-r border-slate-200/80 flex flex-col justify-between hidden md:flex">
    <div class="px-4 py-6 flex flex-col gap-1">
        
        <div class="px-3 mb-4">
            <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Core Sections</span>
        </div>

        <a href="hero-section.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all <?= isActive('hero-section', $current_page); ?>">
            <i data-lucide="layout-template" class="h-4 w-4"></i>
            <span>Hero Section</span>
        </a>

        <a href="aboutus.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all <?= isActive('aboutus', $current_page); ?>">
            <i data-lucide="info" class="h-4 w-4"></i>
            <span>About Us</span>
        </a>

        <a href="why-choose-us.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all <?= isActive('why-choose-us', $current_page); ?>">
            <i data-lucide="help-circle" class="h-4 w-4"></i>
            <span>Why Choose Us</span>
        </a>

        <a href="projects.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all <?= isActive('projects', $current_page); ?>">
            <i data-lucide="folder-kanban" class="h-4 w-4"></i>
            <span>Projects</span>
        </a>

        <a href="blogs.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all <?= isActive('blogs', $current_page); ?>">
            <i data-lucide="book-open" class="h-4 w-4"></i>
            <span>Blogs</span>
        </a>

        <div class="px-3 mt-6 mb-4">
            <span class="text-xs font-bold tracking-wider text-slate-400 uppercase">Media & Feedback</span>
        </div>

        <a href="gallery.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all <?= isActive('gallery', $current_page); ?>">
            <i data-lucide="image" class="h-4 w-4"></i>
            <span>Gallery</span>
        </a>

        <a href="testimonials.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all <?= isActive('testimonials', $current_page); ?>">
            <i data-lucide="message-square" class="h-4 w-4"></i>
            <span>Testimonials</span>
        </a>

        <a href="faqs.php" class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition-all <?= isActive('faqs', $current_page); ?>">
            <i data-lucide="help-circle" class="h-4 w-4"></i>
            <span>FAQs</span>
        </a>
    </div>

    <!-- Bottom Account Action -->
    <div class="p-4 border-t border-slate-100">
        <a href="logout.php" class="flex items-center gap-3 px-3 py-2.5 text-sm text-rose-600 hover:bg-rose-50 rounded-lg transition-colors group">
            <i data-lucide="log-out" class="h-4 w-4 transition-transform group-hover:translate-x-0.5"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>

<!-- Spacer layout block to push main content right on desktop -->
<div class="w-64 hidden md:block shrink-0"></div>