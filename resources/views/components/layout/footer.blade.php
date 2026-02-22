<!-- Footer -->
<footer class="footer relative md:fixed lg:fixed bottom-0 left-0 right-0 bg-gray-800 shadow-lg z-50">
    <div class="container mx-auto px-4 py-2">
        <div class="flex justify-between items-center">
            <!-- Copyright Text - Left -->
            <div class="text-left">
                <p class="text-slate-300 hover:text-green-400 transition-colors duration-200 text-sm">
                    © {{ date('Y') }} {{ __('footer.copyright') }}
                </p>
            </div>
            
            <!-- Visit Counter - Right -->
            <div class="text-right">
                <x-visit-counter />
            </div>
        </div>
    </div>
</footer>
