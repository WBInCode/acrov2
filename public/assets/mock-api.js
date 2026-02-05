/**
 * MOCK API INTERCEPTOR
 * Simulates WordPress REST API responses for the static preview.
 */
(function () {
    const originalFetch = window.fetch;

    // Mock Data Store
    const MOCKS = {
        approvals: [
            { id: 101, email: "nowak@test.pl", first_name: "Anna", last_name: "Nowak", created_at: "2026-01-27 10:00:00" },
            { id: 102, email: "kowalski@test.pl", first_name: "Piotr", last_name: "Kowalski", created_at: "2026-01-27 11:30:00" }
        ],
        activeUsers: [
            { id: 1, email: "admin@club.pl", first_name: "Jan", last_name: "Admin", role: "msc_admin" },
            { id: 2, email: "trener@club.pl", first_name: "Adam", last_name: "Trener", role: "msc_moderator" },
            { id: 3, email: "user@club.pl", first_name: "Kasia", last_name: "Uczestnik", role: "msc_user" }
        ],
        groups: [
            { id: 10, name: "Akrobatyka - Gr. Początkująca", color: "#f59e0b", capacity: 15 },
            { id: 11, name: "Balet - Gr. Zaawansowana", color: "#ec4899", capacity: 10 },
            { id: 12, name: "Judo - Dzieci", color: "#3b82f6", capacity: 20 }
        ],
        sessions: [ // Used for both schedule and attendance
            { id: 501, title: "Trening Obwodowy", starts_at: "2026-01-27 18:00:00", ends_at: "2026-01-27 19:00:00", group_name: "Akrobatyka", group_id: 10, coach_name: "Adam Trener" },
            { id: 502, title: "Rozciąganie", starts_at: "2026-01-28 17:00:00", ends_at: "2026-01-28 18:00:00", group_name: "Balet", group_id: 11, coach_name: "Ewa Balet" }
        ],
        participants: [
            { athlete_id: 3, display_name: "Kasia Uczestnik", status: "present" },
            { athlete_id: 101, display_name: "Anna Nowak (Kandydat)", status: "absent" },
            { athlete_id: 4, display_name: "Michał Zawodnik", status: "" }
        ],
        messages: [
            { id: 1, subject: "Witamy w klubie!", body: "Cieszymy się, że dołączyłeś.", sent_at: "2026-01-01 12:00:00", is_read: 0, sender_name: "Admin" },
            { id: 2, subject: "Opłata za luty", body: "Przypominamy o płatnościach.", sent_at: "2026-01-25 09:00:00", is_read: 1, sender_name: "System" }
        ],
        payments: [] // Empty list for now
    };

    window.fetch = async function (input, init) {
        let url = input;
        if (input instanceof Request) {
            url = input.url;
        }
        url = url.toString();

        // Only intercept calls to our fake API root "localhost:3000/api/" or similar
        // Adjust regex to match what the JS files are calling
        if (url.includes('/api/') || url.includes('wp-json')) {
            console.groupCollapsed(`[MockAPI] Intercepted: ${url}`);

            // Helper to return JSON response
            const jsonResponse = (data) => {
                console.log("Returned Mock Data:", data);
                console.groupEnd();
                return Promise.resolve(new Response(JSON.stringify(data), {
                    status: 200,
                    headers: { 'Content-Type': 'application/json' }
                }));
            };

            const emptyResponse = () => jsonResponse([]);

            // ROUTING LOGIC

            // 1. Approvals
            if (url.match(/\/approvals\/active/)) return jsonResponse(MOCKS.activeUsers);
            if (url.match(/\/approvals/)) return jsonResponse(MOCKS.approvals);

            // 2. Class Types (Groups)
            // api('groups/' + id + '/coaches')
            if (url.match(/\/groups\/\d+\/coaches/)) return jsonResponse([{ user_id: 2, display_name: "Adam Trener" }]);
            // api('groups/' + id + '/members')
            if (url.match(/\/groups\/\d+\/members/)) return jsonResponse([{ athlete_id: 3, display_name: "Kasia Uczestnik" }]);
            // api('groups')
            if (url.match(/\/groups/)) return jsonResponse(MOCKS.groups);

            // 3. Attendance
            // api('attendance/sessions?date=...')
            if (url.match(/\/attendance\/sessions/)) return jsonResponse(MOCKS.sessions);
            // api('attendance/sessions/' + s.id + '/participants')
            if (url.match(/\/attendance\/sessions\/\d+\/participants/)) return jsonResponse(MOCKS.participants);

            // 4. Messages
            if (url.match(/\/messages/)) return jsonResponse(MOCKS.messages);

            // 5. Sessions (Schedule view uses 'sessions' endpoint usually, need to check schedule.js but assuming similar)
            // The file preview-sessions.html uses 'sessions.js'. Let's check if it calls 'sessions'.
            if (url.match(/\/sessions/)) return jsonResponse(MOCKS.sessions);

            // 6. Payments
            if (url.match(/\/payments/)) return jsonResponse(MOCKS.payments);

            // Default fallback for unhandled API calls
            console.warn("Unhandled API Call in Mock:", url);
            console.groupEnd();
            return jsonResponse([]);
        }

        // Pass through non-API requests (like CSS, JS files)
        return originalFetch(input, init);
    };
})();
