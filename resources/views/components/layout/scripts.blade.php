<!-- Alpine.js for interactive components -->

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<!-- Custom App JavaScript -->
<script src="{{ asset('js/app.js') }}"></script>

<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

<!-- Scripts -->
<script>
    // ฟังก์ชันสำหรับ toggle hamburger menu
    function Menu(e) {
        console.log('Menu function called, icon name:', e.name); // Debug log
        
        const navMenu = document.getElementById('navMenu');
        if (!navMenu) {
            console.error('navMenu element not found');
            return;
        }
        
        if (e.name === 'menu') {
            // เปิดเมนู
            e.name = "close";
            navMenu.classList.add('menu-open');
            console.log('Menu opened with smooth animation');
        } else {
            // ปิดเมนู
            e.name = "menu";
            navMenu.classList.remove('menu-open');
            console.log('Menu closed with smooth animation');
        }
    }

    // รอให้ DOM โหลดเสร็จก่อน
    document.addEventListener('DOMContentLoaded', function() {
        // ปิดเมนูเมื่อคลิกข้างนอกเมนู
        document.addEventListener('click', function(event) {
            const navMenu = document.getElementById('navMenu');
            const hamburgerContainer = document.getElementById('hamburger');
            
            if (!navMenu || !hamburgerContainer) return;
            
            const hamburgerIcon = hamburgerContainer.querySelector('ion-icon');
            if (!hamburgerIcon) return;
            
            const isClickInsideMenu = navMenu.contains(event.target);
            const isClickOnHamburger = hamburgerContainer.contains(event.target);

            // หากคลิกข้างนอกเมนูและไม่ใช่ hamburger icon และเมนูเปิดอยู่
            if (!isClickInsideMenu && !isClickOnHamburger && hamburgerIcon.name === 'close') {
                hamburgerIcon.name = "menu";
                navMenu.classList.remove('menu-open');
                console.log('Menu closed by outside click with smooth animation');
            }
        });
    });

    $(document).ready(function() {
        // Smooth scrolling for anchor links
        $(document).on('click', 'a[href^="#"]', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const $targetElement = $('#' + targetId);

            if ($targetElement.length) {
                $('html, body').animate({
                    scrollTop: $targetElement.offset().top - 100
                }, 600);
            }
        });

        // Floating Social Share functionality
        let shareOptionsOpen = false;

        $('#share-toggle').click(function() {
            const $toggle = $(this);
            const $options = $('#share-options');

            if (shareOptionsOpen) {
                // Close share options
                $toggle.removeClass('active');
                $options.removeClass('active');
                shareOptionsOpen = false;
            } else {
                // Open share options
                $toggle.addClass('active');
                $options.addClass('active');
                shareOptionsOpen = true;

                // Update share URLs
                updateShareUrls();
            }
        });

        // Close share options when clicking outside
        $(document).click(function(e) {
            if (!$(e.target).closest('#floating-social-share').length && shareOptionsOpen) {
                $('#share-toggle').removeClass('active');
                $('#share-options').removeClass('active');
                shareOptionsOpen = false;
            }
        });

        // Update share URLs dynamically
        function updateShareUrls() {
            const currentUrl = encodeURIComponent(window.location.href);
            const currentTitle = encodeURIComponent(document.title);
            const currentDescription = encodeURIComponent($('meta[name="description"]').attr('content') ||
                'ฮับดอกไม้ - ศูนย์รวมความรู้เกี่ยวกับดอกไม้และพืชประดับ');

            // Facebook
            $('#share-facebook').attr('href', `https://www.facebook.com/sharer/sharer.php?u=${currentUrl}`);

            // Twitter
            $('#share-twitter').attr('href',
                `https://twitter.com/intent/tweet?url=${currentUrl}&text=${currentTitle}`);

            // LINE
            $('#share-line').attr('href', `https://social-plugins.line.me/lineit/share?url=${currentUrl}`);
        }

        // Social share click handlers
        $('#share-facebook, #share-twitter, #share-line').click(function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            openShareWindow(url, 'Social Share');

            // Close share options after sharing
            $('#share-toggle').removeClass('active');
            $('#share-options').removeClass('active');
            shareOptionsOpen = false;
        });

        // Copy link functionality
        $('#share-copy').click(function() {
            const url = window.location.href;
            copyToClipboard(url, this);

            // Close share options after copying
            setTimeout(() => {
                $('#share-toggle').removeClass('active');
                $('#share-options').removeClass('active');
                shareOptionsOpen = false;
            }, 1500);
        });

        // Back to top button visibility
        $(window).scroll(function() {
            if ($(this).scrollTop() > 300) {
                $('#back-to-top').addClass('visible');
            } else {
                $('#back-to-top').removeClass('visible');
            }
        });

        $('#back-to-top').click(function() {
            $('html, body').animate({
                scrollTop: 0
            }, 600);
            return false;
        });

        // Helper functions
        function openShareWindow(url, title) {
            const width = 600;
            const height = 400;
            const left = (screen.width - width) / 2;
            const top = (screen.height - height) / 2;

            window.open(
                url,
                'share-' + title,
                `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`
            );
        }

        function copyToClipboard(text, button) {
            const $button = $(button);

            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(text).then(() => {
                    showCopySuccess($button);
                }).catch(() => {
                    fallbackCopyToClipboard(text, $button);
                });
            } else {
                fallbackCopyToClipboard(text, $button);
            }
        }

        function fallbackCopyToClipboard(text, $button) {
            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'fixed';
            textArea.style.left = '-999999px';
            textArea.style.top = '-999999px';
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();

            try {
                document.execCommand('copy');
                showCopySuccess($button);
            } catch (err) {
                console.error('Failed to copy: ', err);
                alert('{{ __('social.copy_failed') }}');
            } finally {
                document.body.removeChild(textArea);
            }
        }

        function showCopySuccess($button) {
            const originalClass = $button[0].className;
            $button.addClass('copy-success');

            // Show success message via tooltip or data attribute
            const originalTitle = $button.attr('title');
            $button.attr('title', '{{ __('social.copied') }}');

            setTimeout(() => {
                $button[0].className = originalClass;
                $button.attr('title', originalTitle);
            }, 2000);
        }

        // Add fade-in animation on scroll
        $(window).scroll(function() {
            $('.card').each(function() {
                var elementTop = $(this).offset().top;
                var elementBottom = elementTop + $(this).outerHeight();
                var viewportTop = $(window).scrollTop();
                var viewportBottom = viewportTop + $(window).height();

                if (elementBottom > viewportTop && elementTop < viewportBottom) {
                    $(this).addClass('fade-in');
                }
            });
        });
    });
</script>
