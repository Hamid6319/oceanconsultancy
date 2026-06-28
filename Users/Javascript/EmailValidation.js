document.querySelectorAll('.help-icon').forEach(icon => {
    let tooltipVisible = false;

    icon.addEventListener('click', function(event) {
        event.stopPropagation(); // Prevent the document click event

        if (tooltipVisible) {
            document.querySelector('.tooltip').remove();
            tooltipVisible = false;
        } else {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.innerText = icon.getAttribute('title');
            icon.appendChild(tooltip);

            // Ensure the tooltip is correctly positioned relative to the icon
            const rect = icon.getBoundingClientRect();
            tooltip.style.left = '50%';
            tooltip.style.top = '-35px'; // Adjust this value if necessary
            tooltip.style.transform = 'translateX(-50%)';

            tooltipVisible = true;

            // Optional: Remove the tooltip when clicking outside
            document.addEventListener('click', function() {
                if (tooltipVisible) {
                    tooltip.remove();
                    tooltipVisible = false;
                }
            }, { once: true });
        }
    });
});