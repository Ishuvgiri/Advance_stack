const taskSearch = document.querySelector("[data-task-search]");

if (taskSearch instanceof HTMLInputElement) {
    const taskCards = Array.from(document.querySelectorAll("[data-task-card]"));
    const noSearchResults = document.querySelector("[data-search-empty]");

    taskSearch.addEventListener("input", () => {
        const query = taskSearch.value.trim().toLocaleLowerCase();
        let visibleTasks = 0;

        taskCards.forEach((card) => {
            const matches = card.dataset.search?.includes(query) ?? false;
            card.classList.toggle("hidden", !matches);

            if (matches) {
                visibleTasks += 1;
            }
        });

        noSearchResults?.classList.toggle("hidden", visibleTasks !== 0 || query === "");
    });
}
