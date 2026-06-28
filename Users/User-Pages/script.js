const cards = document.querySelectorAll('.card');

let angle = 0;
let fanInterval;
let distance = 250; // Initial distance between cards

function fanAnimation() {
    angle -= 72; // Adjusted angle for 5 cards

    // Show cards just before rotation starts
    cards.forEach(card => {
        card.style.display = 'block';
    });

    cards.forEach((card, index) => {
        const cardAngle = angle + 72 * index; // Adjusted angle for 5 cards
        card.style.transform = `rotate(${cardAngle}deg) translateY(${distance}px) rotate(${-cardAngle}deg)`;
    });
}

// Initial delay before starting the animation
setTimeout(() => {
    fanAnimation();
    fanInterval = setInterval(fanAnimation, 2000); // Change the interval as needed
}, 1); // Adjust the delay as needed

// Function to stop the animation
function stopAnimation() {
    clearInterval(fanInterval);
}

// Add event listeners to each card
cards.forEach(card => {
    card.addEventListener('click', stopAnimation);
    card.addEventListener('mouseover', stopAnimation);
});






