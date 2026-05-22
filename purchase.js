const pages = document.querySelectorAll(".page");
const tabButtons = document.querySelectorAll(".tab-btn");
const sideButtons = document.querySelectorAll(".side-btn");
function showPage(pageId) {}

    pages.forEach(p => p.style.display = "none");
    document.getElementById(pageId).style.display = "block";

    tabButtons.forEach(b => b.classList.remove("active"));
    const match = [...tabButtons].find(b => b.dataset.page === pageId);
    if(match) match.classList.add("active");

    tabButtons.forEach(btn=>{
    btn.addEventListener("click", ()=>{
        const page = btn.dataset.page;
        if(page) showPage(page);
    });
});
sideButtons.forEach(btn=>{
    btn.addEventListener("click", ()=>{
        const page = btn.dataset.page;
        if(page) showPage(page);
    });
});
const searchBtn = document.getElementById("searchBtn");
const searchInput = document.getElementById("searchInput");


searchBtn.addEventListener("click", ()=>{
    const q = searchInput.value.toLowerCase().trim();


    if(q.includes("pay")) showPage("page12");
    else if(q.includes("ship")) showPage("page13");
    else if(q.includes("receive")) alert("No page added yet");
    else if(q.includes("complete")) alert("No page added yet");
    else if(q.includes("cancel")) alert("No page added yet");
    else if(q.includes("refund")) alert("No page added yet");
    else alert("No results found.");
});








