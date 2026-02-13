document.addEventListener('DOMContentLoaded', function() {

    const tabs = document.querySelectorAll('.tab');
    const contents = document.querySelectorAll('.content');

    tabs.forEach(tab => {
        tab.addEventListener('click', function() {

            tabs.forEach(t => t.classList.remove('active'));
            contents.forEach(c => c.classList.remove('active'));

            this.classList.add('active');

            const target = this.dataset.tab;
            document.getElementById(target).classList.add('active');
        });
    });

});