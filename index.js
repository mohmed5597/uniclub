document.querySelectorAll('.Join[data-club-id]').forEach(function (button) {
    button.addEventListener('click', async function () {
        if (document.body.dataset.loggedIn !== '1') {
            window.location.href = 'login.php';
            return;
        }

        const data = new FormData();
        data.append('club_id', button.dataset.clubId);

        const response = await fetch('join.php', { method: 'POST', body: data });
        const result = await response.json();

        if (result.ok) {
            button.textContent = result.joined ? 'Joined' : 'Join';
            button.classList.toggle('joined', result.joined);
        } else {
            alert(result.message);
        }
    });
});