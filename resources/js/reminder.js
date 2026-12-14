/**
 * Reminder Dzikir Pagi & Petang
 * Notifikasi audio pada jam dzikir pagi (05:00-06:00) dan petang (15:30-16:00)
 */

class ReminderDzikir {
    constructor() {
        this.enabled = localStorage.getItem('mtn_reminder_enabled') === 'true';
        this.audioUrl = '/audio/reminder-dzikir.mp3'; // File audio custom
        this.schedules = [
            { name: 'Pagi', start: 5, startMin: 0, end: 6, endMin: 0 }, // 05:00-06:00
            { name: 'Petang', start: 15, startMin: 30, end: 16, endMin: 0 }, // 15:30-16:00
        ];
        this.checkInterval = null;
        this.lastCheck = null;
        this.notificationShown = {};

        if (this.enabled) {
            this.start();
        }
    }

    /**
     * Mulai scheduler reminder
     */
    start() {
        if (this.checkInterval) return;
        
        // Check setiap menit
        this.checkInterval = setInterval(() => this.check(), 60000);
        
        // Check langsung saat init
        this.check();
    }

    /**
     * Stop scheduler
     */
    stop() {
        if (this.checkInterval) {
            clearInterval(this.checkInterval);
            this.checkInterval = null;
        }
    }

    /**
     * Cek apakah waktu dzikir sekarang
     */
    check() {
        const now = new Date();
        const hours = now.getHours();
        const minutes = now.getMinutes();
        const timeKey = `${hours}:${minutes}`;

        // Cegah double notification dalam 1 menit yang sama
        if (this.lastCheck === timeKey) return;
        this.lastCheck = timeKey;

        for (const schedule of this.schedules) {
            const startTime = schedule.start * 60 + schedule.startMin;
            const endTime = schedule.end * 60 + schedule.endMin;
            const currentTime = hours * 60 + minutes;

            if (currentTime >= startTime && currentTime < endTime) {
                this.notify(schedule);
            }
        }
    }

    /**
     * Tampilkan notifikasi & mainkan audio
     */
    async notify(schedule) {
        // Browser notification
        if ('Notification' in window && Notification.permission === 'granted') {
            new Notification(`Saatnya Dzikir ${schedule.name}`, {
                body: `Waktu dzikir ${schedule.name} telah tiba. Mari amalkan dengan khusyu'`,
                icon: '/images/logo.webp',
                tag: `dzikir-${schedule.name}`,
                requireInteraction: true,
            });
        }

        // Vibration
        if (navigator.vibrate) {
            navigator.vibrate([200, 100, 200, 100, 200]);
        }
    }

    /**
     * Toggle reminder on/off
     */
    toggle() {
        this.enabled = !this.enabled;
        localStorage.setItem('mtn_reminder_enabled', this.enabled);

        if (this.enabled) {
            this.start();
        } else {
            this.stop();
        }

        return this.enabled;
    }

    /**
     * Request permission untuk notifikasi
     */
    async requestPermission() {
        if (!('Notification' in window)) {
            console.warn('Notifikasi tidak didukung browser');
            return false;
        }

        if (Notification.permission === 'granted') {
            return true;
        }

        if (Notification.permission !== 'denied') {
            const permission = await Notification.requestPermission();
            return permission === 'granted';
        }

        return false;
    }
}

// Export instance global
window.dzikurReminder = new ReminderDzikir();

export default ReminderDzikir;
