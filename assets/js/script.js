// assets/js/script.js

// 1. search bar logic
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('global-search');
    const box = document.getElementById('search-results');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const query = this.value;

            if (query.length < 2) {
                box.style.display = 'none';
                return;
            }

            // fetch data from php
            fetch('search.php?q=' + encodeURIComponent(query))
                .then(res => res.json())
                .then(data => {
                    box.innerHTML = '';
                    if (data.length > 0) {
                        box.style.display = 'block';
                        const ul = document.createElement('ul');
                        ul.className = 'search-list';

                        data.forEach(stu => {
                            const li = document.createElement('li');
                            const a = document.createElement('a');
                            a.href = 'students.php?search=' + stu.student_id;
                            a.textContent = `${stu.first_name} ${stu.last_name} (${stu.student_id})`;
                            li.appendChild(a);
                            ul.appendChild(li);
                        });
                        box.appendChild(ul);
                    } else {
                        box.style.display = 'block';
                        box.innerHTML = '<div class="no-results">No matches found</div>';
                    }
                });
        });

        // hide search when clicking outside
        document.addEventListener('click', function (e) {
            if (e.target !== searchInput && e.target !== box) {
                box.style.display = 'none';
            }
        });
    }
});

// 2. popup code
let yesAction = null;

function showConfirm(msg, todo) {
    const modal = document.getElementById('customConfirmModal');
    const txt = document.getElementById('confirmMessage');

    txt.textContent = msg;
    yesAction = todo;

    modal.classList.add('open');
}

function closeConfirm() {
    document.getElementById('customConfirmModal').classList.remove('open');
    yesAction = null;
}

document.addEventListener('DOMContentLoaded', function () {
    // if user clicks yes
    document.getElementById('btnConfirmYes').addEventListener('click', function () {
        if (yesAction) yesAction();
        closeConfirm();
    });

    // if user clicks cancel
    document.getElementById('btnConfirmNo').addEventListener('click', closeConfirm);

    // close if clicked outside the box
    document.getElementById('customConfirmModal').addEventListener('click', function (e) {
        if (e.target === this) closeConfirm();
    });
});
