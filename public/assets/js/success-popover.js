class SuccessPopover {
    constructor(options = {}) {
        this.autoCloseDelay = options.autoCloseDelay || 5000;
        this.container = null;
        this.isVisible = false;
        this.createPopoverElement();
    }

    createPopoverElement() {
        // Créer l'élément du popover
        this.container = document.createElement('div');
        this.container.className = 'success-popover';
        this.container.innerHTML = `
      <div class="success-popover-content">
        <div class="success-popover-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
            <polyline points="22 4 12 14.01 9 11.01"></polyline>
          </svg>
        </div>
        <div class="success-popover-message"></div>
        <button class="success-popover-close">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
        </button>
      </div>
    `;

        // Ajouter au body
        document.body.appendChild(this.container);

        // Ajouter l'écouteur d'événement pour le bouton de fermeture
        const closeButton = this.container.querySelector('.success-popover-close');
        closeButton.addEventListener('click', () => this.hide());
    }

    show(message) {
        // Définir le message
        const messageElement = this.container.querySelector('.success-popover-message');
        messageElement.textContent = message;

        // Afficher le popover
        this.container.classList.add('visible');
        this.isVisible = true;

        // Fermer automatiquement après un délai
        if (this.autoCloseTimer) {
            clearTimeout(this.autoCloseTimer);
        }

        this.autoCloseTimer = setTimeout(() => {
            this.hide();
        }, this.autoCloseDelay);
    }

    hide() {
        // Ajouter la classe de fermeture pour l'animation
        this.container.classList.add('closing');

        // Attendre la fin de l'animation avant de cacher complètement
        setTimeout(() => {
            this.container.classList.remove('visible', 'closing');
            this.isVisible = false;
        }, 300);
    }
}

// Créer une instance globale
window.successPopover = new SuccessPopover();