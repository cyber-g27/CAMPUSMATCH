// public/assets/js/scoreboard.js
async function loadScoreboard() {
  const eventId = document.getElementById("filterEvent")?.value || "";
  const date = document.getElementById("filterDate")?.value || "";
  const teamId = document.getElementById("filterTeam")?.value || "";

  const params = new URLSearchParams({
    event_id: eventId,
    date,
    team_id: teamId,
  });
  const res = await fetch(`/api/scoreboard?${params.toString()}`);
  const data = await res.json();

  const matchBody = document.getElementById("matchesBody");
  if (matchBody) {
    matchBody.innerHTML = data.matches.length
      ? data.matches
          .map(
            (m) => `
          <tr>
            <td><strong>${m.team_a_code}</strong> (${m.team_a_score}) vs <strong>${m.team_b_code}</strong> (${m.team_b_score})</td>
            <td>${m.event_name}</td>
            <td>${m.venue}</td>
            <td>${m.match_date} ${m.start_time.slice(0, 5)}</td>
            <td><span class="badge ${m.status}">${m.status}</span></td>
          </tr>
        `,
          )
          .join("")
      : '<tr><td colspan="5">No matches match the selected filters.</td></tr>';
  }

  const tallyBody = document.getElementById("tallyBody");
  if (tallyBody) {
    tallyBody.innerHTML = data.standings
      .map(
        (s, idx) => `
      <tr>
        <td>#${idx + 1}</td>
        <td><strong>${s.code}</strong> - ${s.name}</td>
        <td><strong>${s.points}</strong></td>
        <td>${s.gold_medals}</td>
        <td>${s.silver_medals}</td>
        <td>${s.bronze_medals}</td>
      </tr>
    `,
      )
      .join("");
  }
}

document.addEventListener("DOMContentLoaded", () => {
  if (document.getElementById("matchesBody")) {
    loadScoreboard();
    setInterval(loadScoreboard, 5000); // Poll every 5s for live updates
    ["filterEvent", "filterDate", "filterTeam"].forEach((id) => {
      document.getElementById(id)?.addEventListener("change", loadScoreboard);
    });
  }
});
