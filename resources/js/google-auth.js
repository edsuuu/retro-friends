const POPUP_WIDTH = 480;
const POPUP_HEIGHT = 640;
const POPUP_NAME = 'retro-google-auth';
const MESSAGE_SOURCE = 'retro-google-auth';

export class GoogleAuth {
    constructor(config = {}) {
        this.config = config;
        this.loading = false;
        this.popup = null;
        this.timer = null;
        this.listener = null;
    }

    init() {
        this.listener = (event) => this.handleMessage(event);

        window.addEventListener('message', this.listener);
    }

    destroy() {
        window.removeEventListener('message', this.listener);
        window.clearInterval(this.timer);
    }

    start(event) {
        if (! this.supportsPopup()) {
            return;
        }

        event.preventDefault();

        if (this.loading) {
            this.popup?.focus();

            return;
        }

        this.popup = window.open(this.config.popupUrl, POPUP_NAME, this.popupFeatures());

        if (! this.popup) {
            window.location.href = this.config.redirectUrl;

            return;
        }

        this.loading = true;
        this.watch();
    }

    handleMessage(event) {
        if (event.origin !== window.location.origin) {
            return;
        }

        const payload = event.data;

        if (! payload || payload.source !== MESSAGE_SOURCE) {
            return;
        }

        if (payload.status === 'success') {
            window.location.href = payload.redirect || this.config.fallbackUrl;

            return;
        }

        this.popup?.close();
        this.reset();

        window.location.href = this.config.redirectUrl;
    }

    supportsPopup() {
        return window.matchMedia('(min-width: 768px)').matches
            && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    }

    popupFeatures() {
        const left = window.screenX + Math.max((window.outerWidth - POPUP_WIDTH) / 2, 0);
        const top = window.screenY + Math.max((window.outerHeight - POPUP_HEIGHT) / 2, 0);

        return `popup=yes,width=${POPUP_WIDTH},height=${POPUP_HEIGHT},left=${left},top=${top}`;
    }

    watch() {
        window.clearInterval(this.timer);

        this.timer = window.setInterval(() => {
            if (this.popup && this.popup.closed) {
                this.reset();
            }
        }, 500);
    }

    reset() {
        window.clearInterval(this.timer);
        this.timer = null;
        this.popup = null;
        this.loading = false;
    }
}
