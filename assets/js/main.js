function startAnimation(){
    const card = document .getElementById("card")
    card.classList.remove("flip");
    void card.offsetHeight;
    card.classList.add("flip");
}