import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('themeToggle', () => ({
    dark: document.documentElement.classList.contains('dark'),

    toggle() {
        this.dark = !this.dark;
        document.documentElement.classList.toggle('dark', this.dark);
        localStorage.setItem('theme', this.dark ? 'dark' : 'light');
    },
}));

Alpine.data('flashcardDeck', (cards) => ({
    queue: cards.map((card, index) => ({ ...card, id: index })),
    reviewed: 0,
    showAnswer: false,

    get current() {
        return this.queue[0];
    },

    get complete() {
        return this.queue.length === 0;
    },

    reviewAgain() {
        const card = this.queue.shift();
        this.queue.push(card);
        this.reviewed++;
        this.showAnswer = false;
    },

    gotIt() {
        this.queue.shift();
        this.reviewed++;
        this.showAnswer = false;
    },
}));

Alpine.start();
