function getValidSelection() {
    const portalCards = document.querySelectorAll('.selection-card[data-key]');
    let activeMainPortal = null;

    portalCards.forEach(card => {
        const key = card.getAttribute('data-key');
        const inp = document.getElementById(`input-${key}`);
        if (inp && inp.checked) {
            activeMainPortal = key;
        }
    });

    if (!activeMainPortal) {
        return { isValid: false, role: null, error: 'Please select a portal (Hotel Property, Hotel Assets, Human Talent, or Vendor Services) before proceeding.' };
    }

    const deskSub = document.querySelector(`.selection-card[data-key="${activeMainPortal}"] + .sub-selections`);
    const childCards = deskSub ? deskSub.querySelectorAll('.sub-card[data-key]') : [];

    if (childCards.length > 0) {
        let activeChildKey = null;
        childCards.forEach(cCard => {
            const cKey = cCard.getAttribute('data-key');
            const cInp = document.getElementById(`input-${cKey}`);
            if (cInp && cInp.checked) {
                activeChildKey = cKey;
            }
        });

        if (!activeChildKey) {
            return { isValid: false, role: null, error: 'Please select a specific role inside the selected portal.' };
        }

        return { isValid: true, role: activeChildKey, mainPortal: activeMainPortal };
    }

    return { isValid: true, role: activeMainPortal, mainPortal: activeMainPortal };
}

function showRoleSelectionError(msg) {
    let alertBox = document.getElementById('role-selection-error-alert');
    if (!alertBox) {
        alertBox = document.createElement('div');
        alertBox.id = 'role-selection-error-alert';
        alertBox.className = 'alert alert-warning alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3';
        alertBox.style.background = '#fff8e6';
        alertBox.style.color = '#856404';
        alertBox.style.borderLeft = '4px solid #b8890f';
        alertBox.innerHTML = `
            <div class="d-flex align-items-center gap-2">
                <i class="fa fa-exclamation-triangle text-warning fs-5"></i>
                <span id="role-error-text" style="font-weight: 600; font-size: 13.5px;">${msg}</span>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        const formCard = document.querySelector('.auth-form-card');
        const formTag = formCard ? formCard.querySelector('form') : null;
        if (formTag) {
            formTag.insertBefore(alertBox, formTag.firstChild);
        }
    } else {
        const textEl = document.getElementById('role-error-text');
        if (textEl) textEl.innerText = msg;
        alertBox.classList.add('show');
        alertBox.style.display = 'block';
    }

    alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function clearRoleSelectionError() {
    const alertBox = document.getElementById('role-selection-error-alert');
    if (alertBox) {
        alertBox.style.display = 'none';
    }
}

function getSelectedRole() {
    const selection = getValidSelection();
    return selection.isValid ? selection.role : 'job-seeker';
}

function handleGoogleLoginClick(e, linkEl) {
    e.preventDefault();
    const selection = getValidSelection();
    if (!selection.isValid) {
        showRoleSelectionError(selection.error);
        return false;
    }
    clearRoleSelectionError();
    const baseUrl = linkEl.getAttribute('href');
    const targetUrl = baseUrl + (baseUrl.includes('?') ? '&' : '?') + 'role=' + encodeURIComponent(selection.role);
    window.location.href = targetUrl;
}

// Dynamic Checkbox cards logic & syncing with exclusive selection behavior
document.addEventListener('DOMContentLoaded', function() {
    const mainPortalCards = document.querySelectorAll('.selection-card[data-key]');
    const mainPortals = [];
    const mainChildrenMap = {};
    const itemsSet = new Set();

    mainPortalCards.forEach(card => {
        const portalKey = card.getAttribute('data-key');
        if (!portalKey) return;
        mainPortals.push(portalKey);
        itemsSet.add(portalKey);

        const children = [];
        const subContainer = card.nextElementSibling;
        if (subContainer && subContainer.classList.contains('sub-selections')) {
            const childCards = subContainer.querySelectorAll('.sub-card[data-key]');
            childCards.forEach(cCard => {
                const childKey = cCard.getAttribute('data-key');
                if (childKey) {
                    children.push(childKey);
                    itemsSet.add(childKey);
                }
            });
        }
        mainChildrenMap[portalKey] = children;
    });

    const items = Array.from(itemsSet);

    function getParentPortal(childKey) {
        for (const [parentKey, children] of Object.entries(mainChildrenMap)) {
            if (children.includes(childKey)) {
                return parentKey;
            }
        }
        return null;
    }

    function closeMainPortal(portalKey) {
        const hiddenInput = document.getElementById(`input-${portalKey}`);
        if (hiddenInput) hiddenInput.checked = false;

        document.querySelectorAll(`.selection-card[data-key="${portalKey}"], .mobile-card[data-key="${portalKey}"]`)
            .forEach(el => el.classList.remove('active'));

        const card = document.querySelector(`.selection-card[data-key="${portalKey}"]`);
        const subContainer = card ? card.nextElementSibling : null;
        if (subContainer && subContainer.classList.contains('sub-selections')) {
            subContainer.classList.remove('open');
        }

        const mobCard = document.querySelector(`.mobile-card[data-key="${portalKey}"]`);
        const mobSubContainer = mobCard ? mobCard.nextElementSibling : null;
        if (mobSubContainer && mobSubContainer.classList.contains('mobile-sub-selections')) {
            mobSubContainer.classList.remove('open');
        }

        const children = mainChildrenMap[portalKey] || [];
        clearChildren(children);

        if (portalKey === 'hotel-assets') {
            clearAssetText();
        }
    }

    function clearChildren(childKeys) {
        childKeys.forEach(childKey => {
            const childInput = document.getElementById(`input-${childKey}`);
            if (childInput && childInput.checked) {
                childInput.checked = false;
                document.querySelectorAll(`.sub-card[data-key="${childKey}"], .mobile-sub-card[data-key="${childKey}"]`)
                    .forEach(el => el.classList.remove('active'));
            }
        });
    }

    items.forEach(item => {
        const isMain = mainPortals.includes(item);
        const deskSelector = `.selection-card[data-key="${item}"], .sub-card[data-key="${item}"]`;
        const mobSelector = `.mobile-card[data-key="${item}"], .mobile-sub-card[data-key="${item}"]`;
        
        const deskEls = document.querySelectorAll(deskSelector);
        const mobEls = document.querySelectorAll(mobSelector);
        let hiddenInput = document.getElementById(`input-${item}`);

        if (!hiddenInput) {
            hiddenInput = document.createElement('input');
            hiddenInput.type = 'checkbox';
            hiddenInput.name = item.replace(/-/g, '_');
            hiddenInput.id = `input-${item}`;
            hiddenInput.style.display = 'none';
            const form = document.querySelector('.auth-form-card form');
            if (form) form.appendChild(hiddenInput);
        }

        function toggleState(checked) {
            if (isMain && checked) {
                mainPortals.forEach(otherKey => {
                    if (otherKey !== item) {
                        closeMainPortal(otherKey);
                    }
                });
            }

            if (!isMain && checked) {
                const parentPortal = getParentPortal(item);
                if (parentPortal) {
                    const siblings = mainChildrenMap[parentPortal] || [];
                    siblings.forEach(siblingKey => {
                        if (siblingKey !== item) {
                            const siblingInput = document.getElementById(`input-${siblingKey}`);
                            if (siblingInput && siblingInput.checked) {
                                siblingInput.checked = false;
                                document.querySelectorAll(`.sub-card[data-key="${siblingKey}"], .mobile-sub-card[data-key="${siblingKey}"]`)
                                    .forEach(el => el.classList.remove('active'));
                            }
                        }
                    });
                }
            }

            hiddenInput.checked = checked;
            
            deskEls.forEach(el => el.classList.toggle('active', checked));
            mobEls.forEach(el => el.classList.toggle('active', checked));

            if (isMain) {
                const card = document.querySelector(`.selection-card[data-key="${item}"]`);
                const subContainer = card ? card.nextElementSibling : null;
                const mobCard = document.querySelector(`.mobile-card[data-key="${item}"]`);
                const mobSubContainer = mobCard ? mobCard.nextElementSibling : null;

                if (checked) {
                    if (subContainer && subContainer.classList.contains('sub-selections')) subContainer.classList.add('open');
                    if (mobSubContainer && mobSubContainer.classList.contains('mobile-sub-selections')) mobSubContainer.classList.add('open');
                } else {
                    if (subContainer && subContainer.classList.contains('sub-selections')) subContainer.classList.remove('open');
                    if (mobSubContainer && mobSubContainer.classList.contains('mobile-sub-selections')) mobSubContainer.classList.remove('open');
                    clearChildren(mainChildrenMap[item] || []);
                    if (item === 'hotel-assets') clearAssetText();
                }
            }

            const currentSel = getValidSelection();
            if (currentSel.isValid) {
                clearRoleSelectionError();
            }
        }

        deskEls.forEach(el => {
            el.addEventListener('click', () => {
                toggleState(!hiddenInput.checked);
            });
        });

        mobEls.forEach(el => {
            el.addEventListener('click', () => {
                toggleState(!hiddenInput.checked);
            });
        });
    });

    const loginForm = document.querySelector('.auth-form-card form');
    if (loginForm) {
        const emailInp = loginForm.querySelector('input[name="email"]');
        if (emailInp) {
            emailInp.addEventListener('input', function() {
                if (this.value.trim().toLowerCase() === 'superadmin@example.com') {
                    clearRoleSelectionError();
                }
            });
        }

        loginForm.addEventListener('submit', function(e) {
            const emailVal = emailInp ? emailInp.value.trim().toLowerCase() : '';
            if (emailVal === 'superadmin@example.com') {
                clearRoleSelectionError();
                return true;
            }

            const selection = getValidSelection();
            if (!selection.isValid) {
                e.preventDefault();
                showRoleSelectionError(selection.error);
                return false;
            }
            clearRoleSelectionError();
        });
    }

    const dAssetInput = document.getElementById('desktop-input-asset-requirement-name');
    const mAssetInput = document.getElementById('mobile-input-asset-requirement-name');
    const finalAssetInput = document.getElementById('input-asset-requirement-name-value');

    function syncAssetInput(val) {
        if (dAssetInput) dAssetInput.value = val;
        if (mAssetInput) mAssetInput.value = val;
        if (finalAssetInput) finalAssetInput.value = val;
    }
    if (dAssetInput) dAssetInput.addEventListener('input', (e) => syncAssetInput(e.target.value));
    if (mAssetInput) mAssetInput.addEventListener('input', (e) => syncAssetInput(e.target.value));

    function clearAssetText() {
        if (dAssetInput) dAssetInput.value = "";
        if (mAssetInput) mAssetInput.value = "";
        if (finalAssetInput) finalAssetInput.value = "";
    }
});
