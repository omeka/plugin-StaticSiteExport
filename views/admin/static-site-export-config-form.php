<div class="field">
    <div class="two columns alpha">
        <label for="sites_directory_path"><?php echo __('Sites directory path'); ?></label>
    </div>
    <div class="inputs five columns omega">
        <p class="explanation"><?php echo __('Enter the absolute path to the directory on the server where your static sites will be saved, for example /var/www/static-sites. The directory must already exist and be writable by the web server.'); ?></p>
        <?php echo $this->formText(
            'sites_directory_path',
            get_option('static_site_export_sites_directory_path')
        ); ?>
    </div>
</div>
