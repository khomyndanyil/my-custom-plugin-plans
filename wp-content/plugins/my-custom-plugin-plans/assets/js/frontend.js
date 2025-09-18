document.addEventListener('DOMContentLoaded', function() {
    const tabButtons = document.querySelectorAll('.plans-tab-btn');
    const tabContents = document.querySelectorAll('.plans-tab');

    tabButtons.forEach(button => {
        button.addEventListener('click', function() {
            const targetTab = this.dataset.tab;
            tabButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            tabContents.forEach(tab => tab.classList.remove('active'));
            const content = document.querySelector(`.plans-tab.${targetTab}`);
            if(content) content.classList.add('active');
        });
    });
});