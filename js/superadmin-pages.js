document.addEventListener('DOMContentLoaded', () => {
    const dialogs = document.querySelectorAll('.sa-dialog');

    document.querySelectorAll('[data-open-dialog]').forEach((button) => {
        button.addEventListener('click', () => {
            const dialog = document.getElementById(button.dataset.openDialog);
            if (dialog instanceof HTMLDialogElement) {
                dialog.showModal();
            }
        });
    });

    document.querySelectorAll('[data-close-dialog]').forEach((button) => {
        button.addEventListener('click', () => button.closest('dialog')?.close());
    });

    dialogs.forEach((dialog) => {
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                dialog.close();
            }
        });
    });

    const teamForm = document.querySelector('[data-team-form]');
    const teamTable = document.querySelector('[data-team-table] tbody');
    const teamSearch = document.querySelector('[data-team-search]');
    const teamCount = document.querySelector('[data-team-count]');
    const teamStatus = document.querySelector('[data-team-status]');
    const teamPagination = document.querySelector('[data-team-pagination]');
    const teamPageButtons = document.querySelector('[data-team-pages]');
    const teamPreviousButton = document.querySelector('[data-team-page-prev]');
    const teamNextButton = document.querySelector('[data-team-page-next]');
    const teamPageSize = 4;
    let currentTeamPage = 1;

    function renderTeamPagination(pageCount) {
        if (!(teamPagination instanceof HTMLElement) || !(teamPageButtons instanceof HTMLElement)) {
            return;
        }

        teamPageButtons.replaceChildren();
        teamPagination.hidden = pageCount <= 1;
        if (teamPreviousButton instanceof HTMLButtonElement) {
            teamPreviousButton.disabled = currentTeamPage <= 1;
        }
        if (teamNextButton instanceof HTMLButtonElement) {
            teamNextButton.disabled = currentTeamPage >= pageCount;
        }

        let pages;
        if (pageCount <= 5) {
            pages = Array.from({ length: pageCount }, (_, index) => index + 1);
        } else if (currentTeamPage <= 3) {
            pages = [1, 2, 3, 'ellipsis', pageCount];
        } else if (currentTeamPage >= pageCount - 2) {
            pages = [1, 'ellipsis', pageCount - 2, pageCount - 1, pageCount];
        } else {
            pages = [1, 'ellipsis', currentTeamPage - 1, currentTeamPage, currentTeamPage + 1, 'ellipsis', pageCount];
        }

        pages.forEach((page) => {
            if (page === 'ellipsis') {
                const ellipsis = document.createElement('span');
                ellipsis.textContent = '…';
                ellipsis.setAttribute('aria-hidden', 'true');
                teamPageButtons.append(ellipsis);
                return;
            }

            const button = document.createElement('button');
            button.type = 'button';
            button.dataset.teamPage = String(page);
            button.textContent = String(page);
            button.setAttribute('aria-label', `Pagina ${page}`);
            if (page === currentTeamPage) {
                button.classList.add('is-current');
                button.setAttribute('aria-current', 'page');
            }
            teamPageButtons.append(button);
        });
    }

    function filterTeams() {
        if (!(teamTable instanceof HTMLTableSectionElement)) {
            return;
        }
        const query = teamSearch instanceof HTMLInputElement ? teamSearch.value.trim().toLocaleLowerCase('nl') : '';
        const rows = [...teamTable.querySelectorAll('[data-team-row]')];
        const matches = rows.filter((row) => row.textContent.toLocaleLowerCase('nl').includes(query));
        const pageCount = Math.max(1, Math.ceil(matches.length / teamPageSize));
        currentTeamPage = Math.min(currentTeamPage, pageCount);
        const start = matches.length === 0 ? 0 : (currentTeamPage - 1) * teamPageSize;
        const visibleRows = new Set(matches.slice(start, start + teamPageSize));

        rows.forEach((row) => {
            row.hidden = !visibleRows.has(row);
        });

        if (teamCount) {
            if (matches.length === 0) {
                teamCount.textContent = '0 resultaten';
            } else {
                const end = Math.min(start + teamPageSize, matches.length);
                const totalLabel = query ? 'resultaten' : 'teams';
                teamCount.textContent = `${start + 1}–${end} van ${matches.length} ${totalLabel}`;
            }
        }
        renderTeamPagination(pageCount);
    }

    if (teamForm instanceof HTMLFormElement && teamTable instanceof HTMLTableSectionElement) {
        teamForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const formData = new FormData(teamForm);
            const teamName = String(formData.get('team-name') ?? '').trim();
            const adminEmail = String(formData.get('team-admin-email') ?? '').trim();
            if (!teamName || !adminEmail) {
                return;
            }

            const row = document.createElement('tr');
            row.dataset.teamRow = '';
            [teamName, adminEmail, '0', 'Uitnodiging verstuurd', 'Beheren'].forEach((value, index) => {
                const cell = document.createElement(index === 0 ? 'th' : 'td');
                if (index === 0) {
                    cell.scope = 'row';
                }
                if (index === 4) {
                    const link = document.createElement('a');
                    link.href = '#beheer';
                    link.textContent = value;
                    cell.append(link);
                } else {
                    cell.textContent = value;
                }
                row.append(cell);
            });
            teamTable.append(row);
            if (teamSearch instanceof HTMLInputElement) {
                teamSearch.value = '';
            }
            currentTeamPage = Math.ceil(teamTable.querySelectorAll('[data-team-row]').length / teamPageSize);
            teamForm.reset();
            teamForm.closest('dialog')?.close();
            filterTeams();
            if (teamStatus) {
                teamStatus.hidden = false;
                teamStatus.textContent = 'Team en uitnodiging zijn alleen aan deze weergave toegevoegd; er is geen serveropslag gekoppeld.';
            }
        });
    }

    teamPagination?.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }
        const button = event.target.closest('button');
        if (!(button instanceof HTMLButtonElement) || button.disabled) {
            return;
        }

        if (button === teamPreviousButton) {
            currentTeamPage -= 1;
        } else if (button === teamNextButton) {
            currentTeamPage += 1;
        } else if (button.dataset.teamPage) {
            currentTeamPage = Number(button.dataset.teamPage);
        }
        filterTeams();
    });

    teamSearch?.addEventListener('input', () => {
        currentTeamPage = 1;
        filterTeams();
    });
    filterTeams();

    const questionRows = document.querySelector('[data-question-rows]');
    const questionCount = document.querySelector('[data-question-count]');
    const questionTotal = document.querySelector('[data-question-total]');
    const questionFeedback = document.querySelector('[data-question-feedback]');
    const themeFilters = document.querySelectorAll('[data-theme-filter]');
    let activeTheme = 'all';
    let editingQuestion = null;

    function filterQuestions() {
        if (!(questionRows instanceof HTMLTableSectionElement)) {
            return;
        }
        const rows = [...questionRows.querySelectorAll('[data-question-row]')];
        const visibleRows = rows.filter((row) => {
            const visible = activeTheme === 'all' || row.dataset.theme === activeTheme;
            row.hidden = !visible;
            return visible;
        });
        if (questionCount) {
            const label = activeTheme === 'all' ? "alle thema's" : activeTheme;
            questionCount.textContent = `${visibleRows.length} vragen · ${label}`;
        }
        if (questionTotal) {
            questionTotal.textContent = String(rows.length);
        }
    }

    themeFilters.forEach((button) => {
        button.addEventListener('click', () => {
            activeTheme = button.dataset.themeFilter ?? 'all';
            themeFilters.forEach((filterButton) => {
                const selected = filterButton === button;
                filterButton.classList.toggle('is-active', selected);
                filterButton.setAttribute('aria-pressed', String(selected));
            });
            filterQuestions();
        });
    });

    const questionDialog = document.getElementById('question-dialog');
    const questionForm = document.querySelector('[data-question-form]');
    const questionTypeButtons = document.querySelectorAll('[data-answer-type]');
    const answerHeading = document.querySelector('[data-answer-heading]');
    const answerDescription = document.querySelector('[data-answer-description]');
    let selectedAnswerType = 'Ja/Nee';

    function setQuestionType(type, selectedButton) {
        selectedAnswerType = type;
        questionTypeButtons.forEach((button) => {
            const selected = button === selectedButton;
            button.classList.toggle('is-selected', selected);
            button.setAttribute('aria-pressed', String(selected));
        });
        if (answerHeading) {
            answerHeading.textContent = type === 'Ja/Nee' ? 'Vaste antwoorden' : `Instellingen · ${type}`;
        }
        if (answerDescription) {
            answerDescription.textContent = type === 'Ja/Nee'
                ? 'Ja en Nee staan vast. Stel per antwoord de punten in.'
                : 'De antwoordopties en puntentoekenning worden bij deze vraag opgeslagen.';
        }
        questionDialog?.querySelectorAll('[data-fixed-answer]').forEach((answer) => {
            answer.hidden = type !== 'Ja/Nee';
        });
    }

    questionTypeButtons.forEach((button) => {
        button.addEventListener('click', () => setQuestionType(button.dataset.answerType ?? 'Ja/Nee', button));
    });

    function openQuestionForEdit(row) {
        if (!(questionDialog instanceof HTMLDialogElement)) {
            return;
        }
        editingQuestion = row;
        const heading = questionDialog.querySelector('#question-dialog-title');
        const theme = questionDialog.querySelector('#question-theme');
        const text = questionDialog.querySelector('#question-text');
        const rowTheme = row.dataset.theme ?? '';
        const rowText = row.querySelector('[data-question-text]')?.textContent ?? '';
        const rowType = row.querySelector('[data-question-type]')?.textContent ?? 'Ja/Nee';
        if (heading) heading.textContent = 'Vraag bewerken';
        if (theme instanceof HTMLSelectElement) theme.value = rowTheme;
        if (text instanceof HTMLInputElement) text.value = rowText;
        const typeButton = [...questionTypeButtons].find((item) => item.dataset.answerType === rowType) ?? questionTypeButtons[0];
        if (typeButton instanceof HTMLButtonElement) {
            setQuestionType(typeButton.dataset.answerType ?? 'Ja/Nee', typeButton);
        }
        questionDialog.showModal();
    }

    questionRows?.addEventListener('click', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }
        const button = event.target.closest('[data-edit-question]');
        const row = button?.closest('[data-question-row]');
        if (row) {
            openQuestionForEdit(row);
        }
    });

    if (questionDialog instanceof HTMLDialogElement) {
        questionDialog.addEventListener('close', () => {
            editingQuestion = null;
            questionForm?.reset();
            const defaultType = [...questionTypeButtons].find((button) => button.dataset.answerType === 'Ja/Nee');
            if (defaultType instanceof HTMLButtonElement) {
                setQuestionType('Ja/Nee', defaultType);
            }
            const heading = questionDialog.querySelector('#question-dialog-title');
            if (heading) heading.textContent = 'Vraag toevoegen';
        });
    }

    if (questionForm instanceof HTMLFormElement && questionRows instanceof HTMLTableSectionElement) {
        questionForm.addEventListener('submit', (event) => {
            event.preventDefault();
            const formData = new FormData(questionForm);
            const theme = String(formData.get('theme') ?? '').trim();
            const text = String(formData.get('question') ?? '').trim();
            if (!theme || !text) {
                return;
            }

            let row = editingQuestion;
            if (!row) {
                row = document.createElement('tr');
                row.dataset.questionRow = '';
                const themeCell = document.createElement('th');
                themeCell.scope = 'row';
                const questionCell = document.createElement('td');
                questionCell.dataset.questionText = '';
                const typeCell = document.createElement('td');
                typeCell.dataset.questionType = '';
                const actionCell = document.createElement('td');
                const editButton = document.createElement('button');
                editButton.className = 'questions-row-action';
                editButton.type = 'button';
                editButton.dataset.editQuestion = '';
                editButton.textContent = 'Bewerken';
                actionCell.append(editButton);
                row.append(themeCell, questionCell, typeCell, actionCell);
                questionRows.append(row);
            }
            row.dataset.theme = theme;
            const cells = row.querySelectorAll('th, td');
            if (cells[0]) cells[0].textContent = theme;
            const questionCell = row.querySelector('[data-question-text]');
            const typeCell = row.querySelector('[data-question-type]');
            if (questionCell) questionCell.textContent = text;
            if (typeCell) typeCell.textContent = selectedAnswerType;
            activeTheme = theme;
            themeFilters.forEach((filterButton) => {
                const selected = filterButton.dataset.themeFilter === theme;
                filterButton.classList.toggle('is-active', selected);
                filterButton.setAttribute('aria-pressed', String(selected));
            });
            questionForm.reset();
            if (questionDialog instanceof HTMLDialogElement) questionDialog.close();
            filterQuestions();
            if (questionFeedback) {
                questionFeedback.hidden = false;
                questionFeedback.textContent = 'De wijziging is alleen in deze weergave toegepast; serveropslag is niet gekoppeld.';
            }
        });
    }

    document.querySelector('[data-publish-questions]')?.addEventListener('click', () => {
        if (!window.confirm('De conceptvragen publiceren als een nieuwe versie?')) {
            return;
        }
        if (questionFeedback) {
            questionFeedback.hidden = false;
            questionFeedback.textContent = 'Publiceren is nog niet gekoppeld aan de backend; de live versie is niet gewijzigd.';
        }
    });

    const articleSearch = document.querySelector('[data-article-search]');
    const articleTheme = document.querySelector('[data-article-theme]');
    const articleStatus = document.querySelector('[data-article-status]');
    const articleRows = document.querySelectorAll('[data-article-row]');
    const articleCount = document.querySelector('[data-article-count]');

    function filterArticles() {
        const query = articleSearch instanceof HTMLInputElement ? articleSearch.value.trim().toLocaleLowerCase('nl') : '';
        const selectedTheme = articleTheme instanceof HTMLSelectElement ? articleTheme.value : "Alle thema's";
        const selectedStatus = articleStatus instanceof HTMLSelectElement ? articleStatus.value : 'Alle statussen';
        let visibleCount = 0;
        articleRows.forEach((row) => {
            const matchesQuery = row.textContent.toLocaleLowerCase('nl').includes(query);
            const matchesTheme = selectedTheme === "Alle thema's" || row.dataset.theme === selectedTheme;
            const matchesStatus = selectedStatus === 'Alle statussen' || row.dataset.status === selectedStatus;
            row.hidden = !(matchesQuery && matchesTheme && matchesStatus);
            if (!row.hidden) visibleCount += 1;
        });
        if (articleCount) {
            articleCount.textContent = `${visibleCount} artikelen · Toon 10 per pagina`;
        }
    }
    articleSearch?.addEventListener('input', filterArticles);
    articleTheme?.addEventListener('change', filterArticles);
    articleStatus?.addEventListener('change', filterArticles);

    const articleTitle = document.querySelector('[data-article-title]');
    const articleIntro = document.querySelector('[data-article-intro]');
    const articleContent = document.querySelector('[data-article-content]');
    const articleStatusMessage = document.querySelector('[data-article-status-message]');
    const previewTitle = document.querySelector('[data-article-preview-title]');
    const modalArticleTitle = document.querySelector('[data-modal-article-title]');
    const modalArticleIntro = document.querySelector('[data-modal-article-intro]');
    const modalArticleContent = document.querySelector('[data-modal-article-content]');

    function updateArticlePreview() {
        const title = articleTitle instanceof HTMLInputElement && articleTitle.value.trim() ? articleTitle.value.trim() : 'Nieuw artikel';
        const intro = articleIntro instanceof HTMLTextAreaElement ? articleIntro.value.trim() : '';
        const body = articleContent instanceof HTMLElement ? articleContent.innerText.trim() : '';
        const theme = document.querySelector('#article-theme');
        const duration = document.querySelector('[data-article-duration]');
        const modalMeta = document.querySelector('[data-modal-article-meta]');
        const sidebarMeta = document.querySelector('[data-sidebar-article-meta]');
        if (previewTitle) previewTitle.textContent = title;
        if (modalArticleTitle) modalArticleTitle.textContent = title;
        if (modalArticleIntro) modalArticleIntro.textContent = intro;
        if (modalArticleContent) modalArticleContent.textContent = body;
        if (modalMeta) {
            const themeName = theme instanceof HTMLSelectElement ? theme.value.toLocaleUpperCase('nl') : 'ARTIKEL';
            const readingTime = duration instanceof HTMLInputElement ? duration.value.toLocaleUpperCase('nl') : '';
            modalMeta.textContent = `${themeName} · ${readingTime} LEZEN`;
            if (sidebarMeta) sidebarMeta.textContent = `${theme instanceof HTMLSelectElement ? theme.value : 'Thema'} · ${duration instanceof HTMLInputElement ? duration.value : ''}`;
        }
    }

    articleTitle?.addEventListener('input', updateArticlePreview);
    articleIntro?.addEventListener('input', updateArticlePreview);
    articleContent?.addEventListener('input', updateArticlePreview);
    document.querySelector('#article-theme')?.addEventListener('change', updateArticlePreview);
    document.querySelector('[data-article-duration]')?.addEventListener('input', updateArticlePreview);

    document.querySelector('[data-open-dialog="article-preview-dialog"]')?.addEventListener('click', updateArticlePreview);

    const imageInput = document.querySelector('[data-article-image-input]');
    const imageButton = document.querySelector('[data-choose-article-image]');
    const articleBanners = document.querySelectorAll('[data-article-banner], [data-article-preview-image], [data-modal-article-image]');
    const articleAlt = document.querySelector('[data-article-alt]');
    articleAlt?.addEventListener('input', () => {
        const label = articleAlt instanceof HTMLInputElement && articleAlt.value.trim()
            ? articleAlt.value.trim()
            : 'Artikelafbeelding';
        articleBanners.forEach((banner) => banner.setAttribute('aria-label', label));
    });
    let currentImageUrl = null;
    imageButton?.addEventListener('click', () => imageInput instanceof HTMLInputElement && imageInput.click());
    imageInput?.addEventListener('change', () => {
        if (!(imageInput instanceof HTMLInputElement) || !imageInput.files?.[0]) {
            return;
        }
        const file = imageInput.files[0];
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            if (articleStatusMessage) articleStatusMessage.textContent = 'Kies een JPG-, PNG- of WebP-afbeelding.';
            imageInput.value = '';
            return;
        }
        if (currentImageUrl) URL.revokeObjectURL(currentImageUrl);
        currentImageUrl = URL.createObjectURL(file);
        articleBanners.forEach((banner) => {
            banner.style.backgroundImage = `url("${currentImageUrl}")`;
            banner.setAttribute('role', 'img');
        });
        if (articleStatusMessage) articleStatusMessage.textContent = `${file.name} is als voorbeeld geladen.`;
    });

    document.querySelectorAll('[data-rich-command]').forEach((button) => {
        button.addEventListener('click', () => {
            if (!(articleContent instanceof HTMLElement)) {
                return;
            }
            articleContent.focus();
            const command = button.dataset.richCommand ?? 'bold';
            let value = button.dataset.richValue ?? '';
            if (command === 'createLink') {
                value = window.prompt('Voer een https-, http- of mailto-link in') ?? '';
                if (!value) {
                    return;
                }
                if (!/^(https?:\/\/|mailto:|\/|#)/i.test(value)) {
                    if (articleStatusMessage) articleStatusMessage.textContent = 'Gebruik een http-, https-, mailto-, lokaal pad of ankerlink.';
                    return;
                }
            }
            if (command !== 'createLink' || value) {
                document.execCommand(command, false, value);
            }
        });
    });

    document.querySelector('[data-save-article]')?.addEventListener('click', () => {
        if (articleStatusMessage) {
            articleStatusMessage.textContent = 'Opslaan is nog niet gekoppeld aan de backend; er is niets opgeslagen.';
        }
    });
    document.querySelector('[data-publish-article]')?.addEventListener('click', () => {
        if (articleStatusMessage) {
            articleStatusMessage.textContent = 'Publiceren is nog niet gekoppeld aan de backend; er is niets gepubliceerd.';
        }
    });
    document.querySelector('[data-archive-article]')?.addEventListener('click', () => {
        if (window.confirm('Dit artikel archiveren?')) {
            if (articleStatusMessage) {
                articleStatusMessage.textContent = 'Archiveren is nog niet gekoppeld aan de backend; het artikel is niet gewijzigd.';
            }
        }
    });

    filterTeams();
    filterQuestions();
    updateArticlePreview();
});
