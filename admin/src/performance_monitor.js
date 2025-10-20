/**
 * Performance Monitor for Notification System
 * Monitors and reports performance metrics
 */

class PerformanceMonitor {
    constructor() {
        this.metrics = {
            apiCalls: 0,
            errors: 0,
            averageResponseTime: 0,
            memoryUsage: 0,
            lastUpdate: Date.now()
        };
        
        this.startMonitoring();
    }
    
    startMonitoring() {
        // Monitor API calls
        this.originalFetch = window.fetch;
        const self = this;
        
        window.fetch = function(...args) {
            const startTime = performance.now();
            self.metrics.apiCalls++;
            
            return self.originalFetch.apply(this, args)
                .then(response => {
                    const endTime = performance.now();
                    const responseTime = endTime - startTime;
                    
                    // Update average response time
                    self.metrics.averageResponseTime = 
                        (self.metrics.averageResponseTime + responseTime) / 2;
                    
                    if (!response.ok) {
                        self.metrics.errors++;
                    }
                    
                    return response;
                })
                .catch(error => {
                    self.metrics.errors++;
                    console.error('API call failed:', error);
                    throw error;
                });
        };
        
        // Monitor memory usage
        this.memoryInterval = setInterval(() => {
            if (performance.memory) {
                this.metrics.memoryUsage = performance.memory.usedJSHeapSize;
            }
        }, 30000); // Check every 30 seconds
        
        // Monitor page visibility
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                this.pauseMonitoring();
            } else {
                this.resumeMonitoring();
            }
        });
    }
    
    pauseMonitoring() {
        if (this.memoryInterval) {
            clearInterval(this.memoryInterval);
        }
    }
    
    resumeMonitoring() {
        this.memoryInterval = setInterval(() => {
            if (performance.memory) {
                this.metrics.memoryUsage = performance.memory.usedJSHeapSize;
            }
        }, 30000);
    }
    
    getMetrics() {
        return {
            ...this.metrics,
            uptime: Date.now() - this.metrics.lastUpdate,
            performanceScore: this.calculatePerformanceScore()
        };
    }
    
    calculatePerformanceScore() {
        let score = 100;
        
        // Deduct points for errors
        if (this.metrics.errors > 0) {
            score -= Math.min(this.metrics.errors * 10, 50);
        }
        
        // Deduct points for slow response times
        if (this.metrics.averageResponseTime > 1000) {
            score -= 20;
        } else if (this.metrics.averageResponseTime > 500) {
            score -= 10;
        }
        
        // Deduct points for high memory usage
        if (this.metrics.memoryUsage > 50 * 1024 * 1024) { // 50MB
            score -= 15;
        }
        
        return Math.max(score, 0);
    }
    
    logPerformanceReport() {
        const metrics = this.getMetrics();
        console.group('🔔 Notification System Performance Report');
        console.log('📊 API Calls:', metrics.apiCalls);
        console.log('❌ Errors:', metrics.errors);
        console.log('⏱️ Average Response Time:', metrics.averageResponseTime.toFixed(2) + 'ms');
        console.log('💾 Memory Usage:', (metrics.memoryUsage / 1024 / 1024).toFixed(2) + 'MB');
        console.log('⏰ Uptime:', (metrics.uptime / 1000).toFixed(2) + 's');
        console.log('🎯 Performance Score:', metrics.performanceScore + '/100');
        console.groupEnd();
        
        return metrics;
    }
    
    destroy() {
        if (this.memoryInterval) {
            clearInterval(this.memoryInterval);
        }
        
        // Restore original fetch
        if (this.originalFetch) {
            window.fetch = this.originalFetch;
        }
    }
}

// Initialize performance monitor
window.performanceMonitor = new PerformanceMonitor();

// Log performance report every 5 minutes
setInterval(() => {
    if (window.NotificationConfig && window.NotificationConfig.debug) {
        window.performanceMonitor.logPerformanceReport();
    }
}, 300000);

// Clean up on page unload
window.addEventListener('beforeunload', () => {
    if (window.performanceMonitor) {
        window.performanceMonitor.destroy();
    }
});
