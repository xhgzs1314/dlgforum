/***************************************************************
auth_game.auth_new 静默验证系统
* @param {*} curlt 验证模式(1-轻量级,2-严格模式)
* @param {*} config 验证级别(1-基础,2-中等,3-高级)
/****************************************************************/
class SilentValidator {
    constructor() {
        this.scores = {
            browser: 0,
            timing: 0,
            events: 0,
            environment: 0
        };
        this.verified = false;
        this.verifyPromise = null;
    }
    async collectBrowserFingerprint() {
        const fingerprint = {
            userAgent: navigator.userAgent,
            language: navigator.language,
            platform: navigator.platform,
            screenResolution: `${screen.width}x${screen.height}`,
            colorDepth: screen.colorDepth,
            timezone: Intl.DateTimeFormat().resolvedOptions().timeZone,
            localStorage: !!window.localStorage,
            sessionStorage: !!window.sessionStorage,
            cookies: navigator.cookieEnabled,
            doNotTrack: navigator.doNotTrack,
            canvas: await this.getCanvasFingerprint(),
            webgl: this.getWebGLFingerprint(),
            fonts: this.getFontFingerprint()
        };
        let score = 0;
        if (fingerprint.localStorage) score += 10;
        if (fingerprint.sessionStorage) score += 10;
        if (fingerprint.cookies) score += 10;
        if (fingerprint.canvas) score += 15;
        if (fingerprint.webgl) score += 15;
        
        this.scores.browser = Math.min(score, 30);
        return fingerprint;
    }

    
    getCanvasFingerprint() {
        try {
            const canvas = document.createElement('canvas');
            const ctx = canvas.getContext('2d');
            canvas.width = 200;
            canvas.height = 50;
            ctx.textBaseline = "top";
            ctx.font = "14px 'Arial'";
            ctx.fillStyle = "#f60";
            ctx.fillRect(0, 0, 100, 50);
            ctx.fillStyle = "#069";
            ctx.fillText("验证测试", 2, 15);
            return canvas.toDataURL();
        } catch(e) {
            return null;
        }
    }

    
    getWebGLFingerprint() {
        try {
            const canvas = document.createElement('canvas');
            const gl = canvas.getContext('webgl') || canvas.getContext('experimental-webgl');
            if (!gl) return null;
            const debugInfo = gl.getExtension('WEBGL_debug_renderer_info');
            if (debugInfo) {
                return gl.getParameter(debugInfo.UNMASKED_RENDERER_WEBGL);
            }
            return null;
        } catch(e) {
            return null;
        }
    }

    
    getFontFingerprint() {
        const fonts = ['Arial', 'Verdana', 'Helvetica', 'Times New Roman', 'Courier New'];
        const baseFonts = ['monospace', 'sans-serif', 'serif'];
        let detected = [];
        
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        canvas.width = 100;
        canvas.height = 50;
        
        fonts.forEach(font => {
            let detectedFlag = false;
            baseFonts.forEach(baseFont => {
                ctx.font = `20px ${font}, ${baseFont}`;
                const width1 = ctx.measureText('mmmmmmmmmmlli').width;
                ctx.font = `20px ${baseFont}`;
                const width2 = ctx.measureText('mmmmmmmmmmlli').width;
                if (width1 !== width2) detectedFlag = true;
            });
            if (detectedFlag) detected.push(font);
        });
        
        return detected;
    }

    
    collectTimingData() {
        const timing = {
            navigationStart: performance.timing.navigationStart,
            domLoading: performance.timing.domLoading,
            domInteractive: performance.timing.domInteractive,
            domContentLoaded: performance.timing.domContentLoaded,
            loadEventEnd: performance.timing.loadEventEnd
        };
        
        const loadTime = timing.loadEventEnd - timing.navigationStart;
        let score = 0;
        
  
        if (loadTime > 100 && loadTime < 10000) score += 20;
        if (loadTime < 5000) score += 10;
        
        this.scores.timing = Math.min(score, 30);
        return timing;
    }

   
    collectEventData() {
        let eventScore = 0;
        let hasMouseMove = false;
        let hasKeyPress = false;
        let hasClick = false;
        
        const mouseMoveHandler = () => { hasMouseMove = true; };
        const keyPressHandler = () => { hasKeyPress = true; };
        const clickHandler = () => { hasClick = true; };
        
        document.addEventListener('mousemove', mouseMoveHandler, { once: true });
        document.addEventListener('keypress', keyPressHandler, { once: true });
        document.addEventListener('click', clickHandler, { once: true });
        
        return new Promise((resolve) => {
            setTimeout(() => {
                if (hasMouseMove) eventScore += 10;
                if (hasKeyPress) eventScore += 10;
                if (hasClick) eventScore += 10;
                
                document.removeEventListener('mousemove', mouseMoveHandler);
                document.removeEventListener('keypress', keyPressHandler);
                document.removeEventListener('click', clickHandler);
                
                this.scores.events = Math.min(eventScore, 30);
                resolve({ hasMouseMove, hasKeyPress, hasClick });
            }, 500);
        });
    }
    collectEnvironmentData() {
        let score = 20; 
        const checkDevTools = () => {
            const start = performance.now();
            debugger;
            const end = performance.now();
            if (end - start > 100) {
                score -= 15;
            }
        };
        checkDevTools();
        if (window.self !== window.top) {
            score -= 10;
        }
        const consoleMethods = ['log', 'info', 'warn', 'error'];
        consoleMethods.forEach(method => {
            if (typeof console[method] !== 'function') {
                score -= 5;
            }
        });
        
        this.scores.environment = Math.max(0, Math.min(score, 30));
        return { devToolsScore: score, inIframe: window.self !== window.top };
    }
    async verify(level = 2) {
        if (this.verifyPromise) return this.verifyPromise;
        this.verifyPromise = (async () => {
            await this.collectBrowserFingerprint();
            this.collectTimingData();
            await this.collectEventData();
            this.collectEnvironmentData();
            const totalScore = Object.values(this.scores).reduce((a, b) => a + b, 0);
            let threshold;
            switch(level) {
                case 1: threshold = 50; break;  // 基础
                case 3: threshold = 80; break;  // 高级
                default: threshold = 65; break; // 中等
            }
            
            this.verified = totalScore >= threshold;
            console.log(`[SilentValidator] 验证完成 - 得分: ${totalScore}/${threshold > 80 ? 100 : 90} - 结果: ${this.verified ? '通过' : '失败'}`);
            
            return this.verified;
        })();
        
        return this.verifyPromise;
    }


    reset() {
        this.scores = {
            browser: 0,
            timing: 0,
            events: 0,
            environment: 0
        };
        this.verified = false;
        this.verifyPromise = null;
    }
}

if (typeof window.auth_game === 'undefined') {
    window.auth_game = {
        auth_new: function (curlt, config) {
            const validator = new SilentValidator();
            return validator.verify(config === undefined ? 2 : config);
        }
    };
}