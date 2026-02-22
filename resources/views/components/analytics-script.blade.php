@if(config('app.google_analytics_id'))
<script>
class AnalyticsDisplay {
    constructor() {
        this.updateInterval = null;
        this.isUpdating = false;
        this.retryCount = 0;
        this.maxRetries = 3;
        this.updateIntervalMs = 60000; // 1 minute
        // Simple analytics without external API
        
        this.init();
    }

    init() {
        // Check if analytics display exists
        if (!document.getElementById('analytics-display')) {
            return;
        }

        // Load analytics data immediately
        this.loadAnalyticsData();
        this.startPeriodicUpdates();
    }

    async loadAnalyticsData() {
        if (this.isUpdating) {
            return;
        }
        
        this.isUpdating = true;
        this.setLoadingState();

        try {
            const response = await fetch('/api/analytics/summary', {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();
            
            if (result.success && result.data) {
                this.updateDisplay(result.data);
                this.retryCount = 0; // Reset retry count on success
            } else {
                throw new Error('Invalid response format');
            }

        } catch (error) {
            this.handleError();
        } finally {
            this.isUpdating = false;
        }
    }


    startPeriodicUpdates() {
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
        }
        
        this.updateInterval = setInterval(() => {
            this.loadAnalyticsData();
        }, this.updateIntervalMs);
    }

    stopPeriodicUpdates() {
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
            this.updateInterval = null;
        }
    }


    setLoadingState() {
        const elements = {
            'realtime-users': document.getElementById('realtime-users'),
            'today-views': document.getElementById('today-views'),
            'total-views': document.getElementById('total-views'),
            'unique-users': document.getElementById('unique-users')
        };

        Object.values(elements).forEach(element => {
            if (element) {
                element.classList.add('loading', 'pulse');
            }
        });
    }

    updateDisplay(data) {
        const updates = {
            'realtime-users': this.formatNumber(data.realtime_users || 0),
            'today-views': this.formatNumber(data.today_pageviews || 0),
            'yesterday-views': this.formatNumber(data.yesterday_pageviews || 0),
            'this-month-views': this.formatNumber(data.this_month_pageviews || 0),
            'last-month-views': this.formatNumber(data.last_month_pageviews || 0),
            'this-year-views': this.formatNumber(data.this_year_pageviews || 0),
            'last-year-views': this.formatNumber(data.last_year_pageviews || 0),
            'total-users': this.formatNumber(data.total_users || 0)
        };

        Object.entries(updates).forEach(([elementId, value]) => {
            const element = document.getElementById(elementId);
            if (element) {
                // Add animation effect
                element.classList.remove('loading', 'error', 'pulse');
                element.style.transform = 'scale(1.1)';
                element.textContent = value;
                
                // Reset animation
                setTimeout(() => {
                    element.style.transform = 'scale(1)';
                }, 200);
            }
        });

        // Update timestamp if available
        if (data.last_updated) {
            // Analytics updated silently
        }
    }

    handleError() {
        this.retryCount++;
        
        const elements = {
            'realtime-users': document.getElementById('realtime-users'),
            'today-views': document.getElementById('today-views'),
            'total-views': document.getElementById('total-views'),
            'unique-users': document.getElementById('unique-users')
        };

        Object.values(elements).forEach(element => {
            if (element) {
                element.classList.remove('loading', 'pulse');
                element.classList.add('error');
                element.textContent = '-';
            }
        });

        // If max retries reached, increase interval
        if (this.retryCount >= this.maxRetries) {
            this.updateIntervalMs = 60000; // Increase to 1 minute
            this.stopPeriodicUpdates();
            this.startPeriodicUpdates();
        }
    }

    formatNumber(num) {
        if (num === null || num === undefined) return '0';
        
        const number = parseInt(num);
        if (isNaN(number)) return '0';
        
        if (number >= 1000000) {
            return (number / 1000000).toFixed(1) + 'M';
        } else if (number >= 1000) {
            return (number / 1000).toFixed(1) + 'K';
        }
        
        return number.toLocaleString();
    }

    destroy() {
        this.stopPeriodicUpdates();
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', function() {
    try {
        window.analyticsDisplay = new AnalyticsDisplay();
    } catch (error) {
        // Analytics initialization failed silently
    }
});

// Cleanup when page is unloaded
window.addEventListener('beforeunload', function() {
    if (window.analyticsDisplay) {
        window.analyticsDisplay.destroy();
    }
});
</script>
@endif
