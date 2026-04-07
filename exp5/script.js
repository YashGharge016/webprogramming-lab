const loadBtn = document.getElementById("loadBtn");
const output = document.getElementById("output");
loadBtn.addEventListener("click", async () => {
    try {
        output.innerHTML = "Loading anime data...";
        const response = await fetch("https://api.jikan.moe/v4/top/anime");
        if (!response.ok) {
            throw new Error("Network error");
        }
        const result = await response.json();
        const animeList = result.data.slice(0, 6); // limit to 6 anime
        output.innerHTML = `<div class="container"></div>`;
        const container = document.querySelector(".container");
        animeList.forEach(anime => {
            const card = document.createElement("div");
            card.className = "card";
            card.innerHTML = `
                <img src="${anime.images.jpg.image_url}" alt="${anime.title}">
                <h3>${anime.title}</h3>
                <p><strong>Rating:</strong> ${anime.score}</p>
            `;
            container.appendChild(card);
        });
    } catch (error) {
        output.innerHTML = "Failed to load anime data.";
        console.error(error);
    }
});
