document.addEventListener("DOMContentLoaded", function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    /* Suggestion chips click - prefill title */
    document.querySelectorAll(".achievement-chip").forEach(function(chip){
        chip.addEventListener("click", function(){
            document.querySelectorAll(".achievement-chip").forEach(c => c.classList.remove("active"));
            this.classList.add("active");
            const titleInput = document.querySelector('.achievement-form input[name="title"], .achievement-form input[type="text"]');
            if (titleInput) {
                titleInput.value = this.textContent.trim();
            }
        });
    });

    /* Add achievement via AJAX */
    const addBtn = document.querySelector(".achievement-add-btn");
    const form = document.querySelector(".achievement-form");
    const countEl = document.getElementById("achievementsCount") || document.querySelector(".achievement-count");
    const listEl = document.getElementById("achievementsList");

    function updateCount(val) {
        if (countEl) {
            countEl.textContent = val !== undefined ? val : document.querySelectorAll(".evidence-card").length;
        }
    }

    addBtn?.addEventListener("click", function(){
        const titleInput = form?.querySelector('.achievement-field:first-child input');
        const areaInput = form?.querySelectorAll('.achievement-row:first-of-type input')[0];
        const propertySelect = form?.querySelector('.achievement-row:first-of-type select');
        const contextTextarea = form?.querySelectorAll('textarea')[0];
        const actionTextarea = form?.querySelectorAll('textarea')[1];
        const metricTextarea = form?.querySelectorAll('textarea')[2];

        const title = titleInput ? titleInput.value.trim() : "";
        if (!title) {
            alert("Please enter an achievement title.");
            return;
        }

        const payload = {
            title: title,
            area: areaInput ? areaInput.value.trim() : '',
            property_type: propertySelect ? propertySelect.value : '',
            context: contextTextarea ? contextTextarea.value.trim() : '',
            action_taken: actionTextarea ? actionTextarea.value.trim() : '',
            metric_value: metricTextarea ? metricTextarea.value.trim() : '',
        };

        addBtn.disabled = true;
        addBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Saving...';

        fetch('/my-profile/achievements', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            addBtn.disabled = false;
            addBtn.innerHTML = '<i class="fa-solid fa-plus"></i> Add';

            if (data.success && data.achievement) {
                const noMsg = document.getElementById('noAchievementsMsg');
                if (noMsg) noMsg.remove();

                const ach = data.achievement;
                const card = document.createElement("div");
                card.className = "evidence-card";
                card.id = `achievementCard${ach.id}`;
                card.setAttribute('data-id', ach.id);
                card.innerHTML = `
                    <div class="evidence-top">
                        <h4>${ach.title}</h4>
                        ${ach.is_measurable ? `
                            <span class="evidence-badge">
                                <i class="fa-solid fa-circle-check"></i>
                                Measurable
                            </span>
                        ` : `
                            <span class="evidence-metric">Add metric</span>
                        `}
                    </div>
                    <p>${ach.area || 'General'} · ${ach.property_type || 'Hotel'}</p>
                    ${ach.context || ach.metric_value ? `<small>${ach.context || ach.metric_value}</small>` : ''}
                    <button type="button" class="evidence-delete" onclick="handleDeleteAchievement(${ach.id})">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                `;

                if (listEl) {
                    listEl.prepend(card);
                }
                updateCount(data.total_count);
                if (form) form.reset();
            } else {
                alert(data.message || 'Error saving achievement');
            }
        })
        .catch(err => {
            addBtn.disabled = false;
            addBtn.innerHTML = '<i class="fa-solid fa-plus"></i> Add';
            console.error(err);
            alert('An error occurred while saving achievement.');
        });
    });

    /* Global Delete Function */
    window.handleDeleteAchievement = function(id) {
        if (!confirm("Are you sure you want to delete this evidence?")) return;

        fetch(`/my-profile/achievements/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const card = document.getElementById(`achievementCard${id}`);
                if (card) card.remove();
                updateCount(data.total_count);
            } else {
                alert(data.message || "Error deleting achievement");
            }
        })
        .catch(err => {
            console.error(err);
            alert("Error connecting to server.");
        });
    };
});
