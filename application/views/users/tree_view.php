<?php include('uheader.php'); ?>
<?php include('usidebar.php'); ?>

<style>
.tree-center {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    min-height: 500px;
}
.responsive-svg {
    width: 100%;
    height: auto;
}
.tooltip {
    position: absolute;
    padding: 10px;
    background: rgba(0,0,0,0.8);
    color: #fff;
    border-radius: 6px;
    pointer-events: none;
    font-size: 13px;
    max-width: 90vw;
    z-index: 999;
}
</style>

<script>
document.addEventListener("DOMContentLoaded", () => {
    if ($("#title").length > 0) $(".title").html($("#title").html());
});
</script>

<div id="title" class="d-none">Binary Tree-latest</div>

<main class="adminuiux-content has-sidebar" onclick="contentClick()">
    <div class="container mt-3" id="main-content">
        <div class="row gx-3">
            <div class="col-12 mb-3">
                <div class="card adminuiux-card">
                    <div class="card-header d-flex justify-content-between">
                        <h3>Binary Tree</h3>
                        <button id="backButton" onclick="goBacktree()" class="btn btn-secondary" style="display: none;">Back</button>
                    </div>
                    <div class="card-body pt-2">
                        <div id="tree" class="tree-center"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include('ufooter.php'); ?>

<script>
// ✅ tree JSON is directly passed from controller
const initialData = <?= $tree ?>;

const subtreeHistory = [];

// -------------------------
// Render tree function
// -------------------------
function renderTree(data) {
    const container = document.getElementById("tree");
    const width = Math.max(container.clientWidth, 400);
    const height = Math.max(container.clientHeight, 500);

    d3.select("#tree svg").remove(); // Clear previous tree

    const svg = d3.select("#tree")
        .append("svg")
        .attr("viewBox", `0 0 ${width} ${height}`)
        .attr("preserveAspectRatio", "xMidYMid meet")
        .classed("responsive-svg", true)
        .append("g")
        .attr("transform", "translate(0, 40)");

    const nodeWidth = 210;
    const treeWidth = Math.max((data.children || []).length * nodeWidth, width - 150);
    const treeLayout = d3.tree().size([treeWidth, height - 150]);

    let root = d3.hierarchy(data);
    treeLayout(root);

    const tooltip = d3.select("body").select(".tooltip").empty()
        ? d3.select("body").append("div").attr("class", "tooltip").style("opacity", 0)
        : d3.select("body").select(".tooltip");

    // Links
    svg.selectAll(".link")
        .data(root.links())
        .enter()
        .append("line")
        .attr("class", "link")
        .attr("x1", d => d.source.x)
        .attr("y1", d => d.source.y)
        .attr("x2", d => d.target.x)
        .attr("y2", d => d.target.y)
        .style("stroke", "#ccc");

    // Nodes
    const node = svg.selectAll(".node")
        .data(root.descendants())
        .enter()
        .append("g")
        .attr("class", "node")
        .attr("transform", d => `translate(${d.x}, ${d.y})`);

    node.append("circle")
        .attr("r", 30)
        .style("fill", d => d.depth === 0 ? "orange" : "white")
        .on("mouseover", function(event, d) {
            // ✅ fetch user data dynamically
            fetch(`${ubase_Url}user/get_user_dataa/${d.data.user_id}`)
                .then(res => res.json())
                .then(userData => {
                    tooltip
                        .style("display", "block")
                        .style("opacity", 0.95)
                        .html(`
                            <table>
                               
                                <tr><th>Activation:</th><td class="${userData.istopup == 1 ? 'text-success' : 'text-danger'}">${userData.istopup == 1 ? 'Active' : 'Inactive'}</td></tr>
                                <tr><th>User:</th><td>${userData.fullname || 'N/A'}</td></tr>
                                <tr><th>Sponsor:</th><td>${userData.sponserd_id || 'N/A'}</td></tr>
                                <tr><th>Parent:</th><td>${userData.parent_idd || 'N/A'}</td></tr>
                                <tr><th>Left Team:</th><td>${userData.left_team || 0}</td></tr>
                                <tr><th>Right Team:</th><td>${userData.right_team || 0}</td></tr>
                                <tr><th>Left PV:</th><td>${userData.left_pv || 0}</td></tr>
                                <tr><th>Right PV:</th><td>${userData.right_pv || 0}</td></tr>
                            </table>
                        `)
                        .style("left", (event.pageX + 10) + "px")
                        .style("top", (event.pageY - 30) + "px");
                });
        })
        .on("mousemove", function(event) {
            tooltip
                .style("left", (event.pageX + 10) + "px")
                .style("top", (event.pageY - 30) + "px");
        })
        .on("mouseout", function() {
            tooltip.style("display", "none");
        })
        .on("click", (event, d) => {
            if (d.data.user_id) {
                subtreeHistory.push(d.data.user_id);
                loadSubtree(d.data.user_id);
            }
            tooltip.style("display", "none");
        });

    node.append("text")
        .attr("dy", 5)
        .attr("text-anchor", "middle")
        .text(d => d.data.user_id);
}

// -------------------------
// Subtree loader
// -------------------------
function loadSubtree(userId) {
    fetch(`${ubase_Url}/user/subtree/${userId}`)
        .then(res => res.json())
        .then(data => {
            const newData = {
                user_id: userId,
                children: data
            };
            renderTree(newData);
            updateBackButtonVisibility();
        })
        .catch(err => console.error('Subtree load error:', err));
}

// -------------------------
// Back button
// -------------------------
function goBacktree() {
    if (subtreeHistory.length < 2) return;
    subtreeHistory.pop();
    const prevUserId = subtreeHistory[subtreeHistory.length - 1];
    loadSubtree(prevUserId);
}

function updateBackButtonVisibility() {
    const backButton = document.getElementById("backButton");
    backButton.style.display = subtreeHistory.length > 1 ? "inline-block" : "none";
}

// -------------------------
// Init render
// -------------------------
renderTree(initialData);
subtreeHistory.push(initialData.user_id);
window.addEventListener("resize", () => renderTree(initialData));
</script>
