window.addEventListener('load', function () {
    alert('Welcome to the Volunteer Opportunities Portal!');
});

const toggleButton = document.getElementById('toggle-info');
const extraInfo = document.getElementById('extra-info');

toggleButton.addEventListener('click', function () {
    extraInfo.hidden = !extraInfo.hidden;
});