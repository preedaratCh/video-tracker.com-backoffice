<!-- Floating Social Share Button -->
<div id="floating-social-share" class="floating-social-share">
    <!-- Main Share Button -->
    <button id="share-toggle" class="share-toggle-btn bg-purple" title="{{ __('social.share_this_page') }}">
        <i class="fas fa-share-alt"></i>
    </button>
    
    <!-- Share Options (Hidden by default) -->
    <div id="share-options" class="share-options">
        <a href="#" id="share-facebook" class="share-option facebook" title="{{ __('social.share_on_facebook') }}">
            <i class="fab fa-facebook-f"></i>
        </a>
        <a href="#" id="share-twitter" class="share-option twitter" title="{{ __('social.share_on_twitter') }}">
            <i class="fab fa-twitter"></i>
        </a>
        <a href="#" id="share-line" class="share-option line" title="{{ __('social.share_on_line') }}">
            <i class="fab fa-line"></i>
        </a>
        <button type="button" id="share-copy" class="share-option copy" title="{{ __('social.copy_link') }}">
            <i class="fas fa-link"></i>
        </button>
    </div>
</div> 