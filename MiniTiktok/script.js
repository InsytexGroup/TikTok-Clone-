document.addEventListener("DOMContentLoaded", () => {
    // For all comment-submit buttons
    document.querySelectorAll(".comment-submit").forEach(btn => {
        btn.addEventListener("click", () => {
            const videoId = btn.getAttribute("data-video-id");
            const textarea = document.querySelector(`.comment-input[data-video-id='${videoId}']`);
            const comment = textarea.value.trim();
            if (!comment) return;

            fetch("comment.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ video_id: videoId, comment: comment })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    const container = document.getElementById("comments-" + videoId);
                    container.innerHTML = "";
                    data.comments.forEach(c => {
                        const p = document.createElement("p");
                        p.textContent = c.username + ": " + c.comment;
                        container.appendChild(p);
                    });
                    textarea.value = "";
                } else {
                    alert(data.message || "Error posting comment");
                }
            })
            .catch(err => {
                console.error("Error:", err);
            });
        });
    });

    // For all like buttons
    document.querySelectorAll(".like-btn").forEach(btn => {
        btn.addEventListener("click", () => {
            const videoId = btn.getAttribute("data-video-id");
            fetch("like.php", {
                method: "POST",
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify({ video_id: videoId })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === "success") {
                    btn.textContent = data.action === "liked" ? "Unlike" : "Like";
                    const span = document.querySelector(`.like-count[data-video-id='${videoId}']`);
                    if (span) span.textContent = data.like_count;
                } else {
                    alert(data.message || "Error toggling like");
                }
            })
            .catch(err => {
                console.error("Error:", err);
            });
        });
    });
});
