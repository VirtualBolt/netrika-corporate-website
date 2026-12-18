<?php $__env->startSection('title', 'Homepage Content'); ?>
<?php $__env->startSection('heading', 'Edit Homepage Content'); ?>

<?php $__env->startSection('content'); ?>
<div class="panel">
    <form action="<?php echo e(route('admin.settings.update')); ?>" method="POST" class="form-grid">
        <?php echo csrf_field(); ?>

        <h3 style="color:var(--navy);font-size:15px;">Topbar &amp; Contact Info</h3>
        <div class="form-2col">
            <div class="field">
                <label>Phone Number</label>
                <input type="text" name="phone" value="<?php echo e(old('phone', $settings['phone'] ?? '')); ?>">
            </div>
            <div class="field">
                <label>Email Address</label>
                <input type="email" name="email" value="<?php echo e(old('email', $settings['email'] ?? '')); ?>">
            </div>
        </div>
        <div class="field">
            <label>Location</label>
            <input type="text" name="location" value="<?php echo e(old('location', $settings['location'] ?? '')); ?>">
        </div>

        <hr style="border:0;border-top:1px solid var(--line);margin:6px 0;">
        <h3 style="color:var(--navy);font-size:15px;">Hero Section</h3>
        <div class="field">
            <label>Eyebrow Text</label>
            <input type="text" name="hero_eyebrow" value="<?php echo e(old('hero_eyebrow', $settings['hero_eyebrow'] ?? '')); ?>">
        </div>
        <div class="form-2col">
            <div class="field">
                <label>Hero Title</label>
                <input type="text" name="hero_title" value="<?php echo e(old('hero_title', $settings['hero_title'] ?? '')); ?>">
            </div>
            <div class="field">
                <label>Highlighted Word (Blue)</label>
                <input type="text" name="hero_title_highlight" value="<?php echo e(old('hero_title_highlight', $settings['hero_title_highlight'] ?? '')); ?>">
            </div>
        </div>
        <div class="field">
            <label>Hero Subtitle</label>
            <textarea name="hero_subtitle" rows="2"><?php echo e(old('hero_subtitle', $settings['hero_subtitle'] ?? '')); ?></textarea>
        </div>

        <hr style="border:0;border-top:1px solid var(--line);margin:6px 0;">
        <h3 style="color:var(--navy);font-size:15px;">Services &amp; About Sections</h3>
        <div class="form-2col">
            <div class="field">
                <label>Services Heading</label>
                <input type="text" name="services_heading" value="<?php echo e(old('services_heading', $settings['services_heading'] ?? '')); ?>">
            </div>
            <div class="field">
                <label>Services Subtext</label>
                <input type="text" name="services_subtext" value="<?php echo e(old('services_subtext', $settings['services_subtext'] ?? '')); ?>">
            </div>
        </div>
        <div class="field">
            <label>About Heading</label>
            <input type="text" name="about_heading" value="<?php echo e(old('about_heading', $settings['about_heading'] ?? '')); ?>">
        </div>
        <div class="field">
            <label>About Description</label>
            <textarea name="about_text" rows="3"><?php echo e(old('about_text', $settings['about_text'] ?? '')); ?></textarea>
        </div>

        <div class="form-2col">
            <div class="field">
                <label>Stat 1 Number (Years)</label>
                <input type="text" name="stat_years" value="<?php echo e(old('stat_years', $settings['stat_years'] ?? '10')); ?>">
            </div>
            <div class="field">
                <label>Stat 1 Label</label>
                <input type="text" name="stat_years_label" value="<?php echo e(old('stat_years_label', $settings['stat_years_label'] ?? 'Years of Excellence')); ?>">
            </div>
        </div>
        <div class="form-2col">
            <div class="field">
                <label>Stat 2 Number (Clients)</label>
                <input type="text" name="stat_clients" value="<?php echo e(old('stat_clients', $settings['stat_clients'] ?? '500')); ?>">
            </div>
            <div class="field">
                <label>Stat 2 Label</label>
                <input type="text" name="stat_clients_label" value="<?php echo e(old('stat_clients_label', $settings['stat_clients_label'] ?? 'Happy Clients')); ?>">
            </div>
        </div>
        <div class="form-2col">
            <div class="field">
                <label>Stat 3 Number (Countries)</label>
                <input type="text" name="stat_countries" value="<?php echo e(old('stat_countries', $settings['stat_countries'] ?? '25')); ?>">
            </div>
            <div class="field">
                <label>Stat 3 Label</label>
                <input type="text" name="stat_countries_label" value="<?php echo e(old('stat_countries_label', $settings['stat_countries_label'] ?? 'Countries')); ?>">
            </div>
        </div>

        <hr style="border:0;border-top:1px solid var(--line);margin:6px 0;">
        <h3 style="color:var(--navy);font-size:15px;">CTA &amp; Footer</h3>
        <div class="form-2col">
            <div class="field">
                <label>CTA Card Title</label>
                <input type="text" name="cta_card_title" value="<?php echo e(old('cta_card_title', $settings['cta_card_title'] ?? '')); ?>">
            </div>
            <div class="field">
                <label>CTA Card Text</label>
                <input type="text" name="cta_card_text" value="<?php echo e(old('cta_card_text', $settings['cta_card_text'] ?? '')); ?>">
            </div>
        </div>
        <div class="form-2col">
            <div class="field">
                <label>Bottom Banner Title</label>
                <input type="text" name="cta_band_title" value="<?php echo e(old('cta_band_title', $settings['cta_band_title'] ?? '')); ?>">
            </div>
            <div class="field">
                <label>Bottom Banner Text</label>
                <input type="text" name="cta_band_text" value="<?php echo e(old('cta_band_text', $settings['cta_band_text'] ?? '')); ?>">
            </div>
        </div>
        <div class="form-2col">
            <div class="field">
                <label>Footer Tagline</label>
                <input type="text" name="footer_tagline" value="<?php echo e(old('footer_tagline', $settings['footer_tagline'] ?? '')); ?>">
            </div>
            <div class="field">
                <label>Footer Copyright</label>
                <input type="text" name="footer_copyright" value="<?php echo e(old('footer_copyright', $settings['footer_copyright'] ?? '')); ?>">
            </div>
        </div>

        <div>
            <button type="submit" class="btn">Save Homepage Content</button>
        </div>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/drexxthedestroyer/Documents/netrika/resources/views/admin/settings.blade.php ENDPATH**/ ?>