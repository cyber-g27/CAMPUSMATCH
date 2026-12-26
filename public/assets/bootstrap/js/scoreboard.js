// CampusMatch Public Scoreboard — live polling with safe escaping
function cmEscape(str) {
  return String(str ?? "")
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#39;");
}

async function loadScoreboard() {
  const eventId = document.getElementById("filterEvent")?.value || "";
  const date = document.getElementById("filterDate")?.value || "";
  const teamId = document.getElementById("filterTeam")?.value || "";

  const params = new URLSearchParams({
    event_id: eventId,
    date,
    team_id: teamId,
  });

  try {
    const res = await fetch(`/api/scoreboard?${params.toString()}`);
    if (!res.ok) return;
    const data = await res.json();

    const matchBody = document.getElementById("matchesBody");
    if (matchBody && Array.isArray(data.matches)) {
      matchBody.innerHTML = data.matches.length
        ? data.matches
            .map((m) => {
              const status = cmEscape(m.status);
              const startTime = m.start_time
                ? String(m.start_time).slice(0, 5)
                : "";
              return `
                <tr>
                  <td><strong>${cmEscape(m.team_a_code)}</strong> <span class="muted">(${cmEscape(m.team_a_score)})</span> vs <strong>${cmEscape(m.team_b_code)}</strong> <span class="muted">(${cmEscape(m.team_b_score)})</span></td>
                  <td>${cmEscape(m.event_name)}</td>
                  <td>${cmEscape(m.venue)}</td>
                  <td>${cmEscape(m.match_date)} ${cmEscape(startTime)}</td>
                  <td><span class="badge ${status}">${status}</span></td>
                </tr>
              `;
            })
            .join("")
        : '<tr><td class="empty" colspan="5">No matches match the selected filters.</td></tr>';
    }

    const tallyBody = document.getElementById("tallyBody");
    if (tallyBody && Array.isArray(data.standings)) {
      tallyBody.innerHTML = data.standings.length
        ? data.standings
            .map((s, idx) => {
              const rank = idx + 1;
              return `
                <tr>
                  <td><span class="rank-pill ${rank === 1 ? "rank-pill--1" : ""}">${rank}</span></td>
                  <td><strong>${cmEscape(s.code)}</strong> <span class="muted">${cmEscape(s.name)}</span></td>
                  <td>${cmEscape(s.gold_medals)}</td>
                  <td>${cmEscape(s.silver_medals)}</td>
                  <td>${cmEscape(s.bronze_medals)}</td>
                  <td><strong>${cmEscape(s.points)}</strong></td>
                </tr>
              `;
            })
            .join("")
        : '<tr><td class="empty" colspan="6">No standings yet.</td></tr>';
    }

    const statTeams = document.getElementById("statTeams");
    if (statTeams && Array.isArray(data.standings))
      statTeams.textContent = data.standings.length;

    const statMatches = document.getElementById("statMatches");
    if (statMatches && Array.isArray(data.matches))
      statMatches.textContent = data.matches.length;
  } catch (err) {
    // Keep existing UI visible if polling briefly fails
  }
}

document.addEventListener("DOMContentLoaded", () => {
  if (document.getElementById("matchesBody")) {
    loadScoreboard();
    setInterval(loadScoreboard, 5000);
    ["filterEvent", "filterDate", "filterTeam"].forEach((id) => {
      document.getElementById(id)?.addEventListener("change", loadScoreboard);
    });
  }
});
