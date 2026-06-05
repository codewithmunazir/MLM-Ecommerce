<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Binary Tree</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body {
      background: #121212;
    }
    .tree-card {
      background: #1e1e1e;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.5);
      padding: 0px;
      margin-top: 20px;
    }
    .responsive-svg {
      width: 100%;
      /* height: auto; */
    }
    .tooltip {
      position: absolute;
      padding: 10px;
      background: #222;
      color: #fff;
      border-radius: 8px;
      font-size: 14px;
      display: none;
      z-index: 1000;
      max-width: 280px;
    }
    .tooltip table {
      color: #fff;
      font-size: 12px;
      border-collapse: collapse;
      width: 100%;
    }
    .tooltip th, .tooltip td {
      padding: 4px 6px;
      border: 1px solid transparent;
      transition: border 0.3s;
    }
    .tooltip tr:hover th,
    .tooltip tr:hover td {
      border: 1px solid #00ffcc; /* glowing border on hover */
    }
    /* Make SVG scrollable horizontally on small screens */
    .svg-wrapper {
      overflow-x: auto;
      overflow-y: hidden;
      width: 100%;
    }
  </style>
</head>
<body>

<div class="container-fluid">
  <div class="row">
    <div class="col-12 text-center my-3">
        <div class="d-flex justify-content-between">
            <a href="<?php echo base_url('dashboard'); ?>" id="dashboardbackBtn" class="btn btn-primary">⬅ Dashboard</a>
            <button id="backBtn" class="btn btn-light">⬅ Back</button>
        </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="tree-card">
        <div class="svg-wrapper">
          <svg id="treeSvg" class="responsive-svg"></svg>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="tooltip" class="tooltip"></div>

<!-- D3.js -->
<script src="https://d3js.org/d3.v7.min.js"></script>

<script>
let currentRootId = "<?= $tree['user_id'] ?>"; 
const ubase_Url = "<?= base_url(); ?>";
let treeData = <?= json_encode($tree, JSON_PRETTY_PRINT); ?>;

const tooltip = d3.select("#tooltip");
let subtreeHistory = [currentRootId];  

function buildBinaryTree(node, depth, maxDepth) {
    if (depth >= maxDepth) return null;

    if (!node.children) node.children = {};

    node.children.left = node.children.left || { user_id: "Empty", istopup: 0 };
    node.children.right = node.children.right || { user_id: "Empty", istopup: 0 };

    buildBinaryTree(node.children.left, depth + 1, maxDepth);
    buildBinaryTree(node.children.right, depth + 1, maxDepth);

    return node;
}

function renderTree(data) {
    d3.select("#treeSvg").selectAll("*").remove();

    // Always build tree with depth = 2
    data = buildBinaryTree(data, 0, 2);

    const width = Math.max(window.innerWidth, 620);
    const height = 400;
    const svg = d3.select("#treeSvg").attr("width", width).attr("height", height);
    const g = svg.append("g").attr("transform", `translate(${width/2},50)`);

    const treeLayout = d3.tree().size([width - 240, 300]);
    const root = d3.hierarchy(data, d => {
        const children = [];
        if (d.children) {
            if (d.children.left) children.push(d.children.left);
            if (d.children.right) children.push(d.children.right);
        }
        return children.length ? children : null;
    });

    treeLayout(root);

    // Links (curved, like diagram)
    g.selectAll("path")
     .data(root.links())
     .enter()
     .append("path")
     .attr("d", d3.linkVertical()
        .x(d => d.x - width/2)
        .y(d => d.y)
     )
     .attr("stroke", "#aaa")
     .attr("stroke-width", 3)
     .attr("fill", "none");

    // Nodes as rounded rectangles
    const node = g.selectAll("g.node")
        .data(root.descendants())
        .enter()
        .append("g")
        .attr("class", "node")
        .attr("transform", d => `translate(${d.x - width/2},${d.y})`);

    const rectW = 50, rectH = 40;

    node.append("rect")
        .attr("x", -rectW/2)
        .attr("y", -rectH/2)
        .attr("rx", 12).attr("ry", 12)  // rounded corners
        .attr("width", rectW)
        .attr("height", rectH)
        .style("fill", d => {
            if (d.data.user_id === "Empty") return "#fff";
            return d.depth === 0 ? "#ff9800" : (d.data.istopup==1 ? "#28a745" : "#444");
        })
        .style("stroke", "#999")
        .style("stroke-width", "2px")
        .style("cursor", d => d.data.user_id === "Empty" ? "default" : "pointer")
        .on("dblclick", function(event, d) {
            if (d.data.user_id === "Empty") return;
            loadSubtree(d.data.user_id);
        })
        .on("touchend", function(event, d) {
            if (d.data.user_id === "Empty") return;
            if (!this.lastTap) { this.lastTap = new Date().getTime(); return; }
            let currentTime = new Date().getTime();
            if (currentTime - this.lastTap < 300) {
                loadSubtree(d.data.user_id);
            }
            this.lastTap = currentTime;
        })
        .on("mouseover", function(event, d) {
            if (d.data.user_id === "Empty") return;
            fetch(`${ubase_Url}user/get_user_dataa/${d.data.user_id}`)
                .then(res => res.json())
                .then(userData => {
                    tooltip.style("display","block")
                        .style("opacity",0.95)
                        .html(`<table>
                            <tr><th>Activation:</th><td class="${userData.istopup==1?'text-success':'text-danger'}">${userData.istopup==1?'Active':'Inactive'}</td></tr>
                            <tr><th>User:</th><td>${userData.fullname||'N/A'}</td></tr>
                            <tr><th>Sponsor:</th><td>${userData.sponserd_id||'N/A'}</td></tr>
                            <tr><th>Parent:</th><td>${userData.parent_idd||'N/A'}</td></tr>
                            <tr><th>Left Team:</th><td>${userData.left_team||0}</td></tr>
                            <tr><th>Right Team:</th><td>${userData.right_team||0}</td></tr>
                            <tr><th>Left PV:</th><td>${userData.left_pv||0}</td></tr>
                            <tr><th>Right PV:</th><td>${userData.right_pv||0}</td></tr>
                        </table>`)
                        .style("left",(event.pageX+10)+"px")
                        .style("top",(event.pageY-30)+"px");
                });
        })
        .on("mouseout", function(){ tooltip.style("display","none"); });

    // Labels inside the boxes
    node.append("text")
        .attr("dy", 5)
        .attr("text-anchor", "middle")
        .text(d => d.data.user_id === "Empty" ? "" : d.data.user_id)
        .style("font-size", "10px")
        .style("fill", "#fff")
        .style("text", "bold");
}


function loadSubtree(userId) {
    fetch(ubase_Url + "user/getany_tree", {
        method: "POST",
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: "user_id=" + userId
    })
    .then(res => res.json())
    .then(subtree => {
        currentRootId = userId;
        subtreeHistory.push(currentRootId);
        renderTree(subtree);
        updateBackButtonVisibility();
    });
}


function goBackTree() {
    if (subtreeHistory.length < 2) return;
    subtreeHistory.pop();
    const prevUserId = subtreeHistory[subtreeHistory.length - 1];
    fetch(ubase_Url + "user/getany_tree", {
        method: "POST",
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: "user_id=" + prevUserId
    })
    .then(res => res.json())
    .then(tree => {
        currentRootId = prevUserId;
        renderTree(tree);
        updateBackButtonVisibility();
    });
}

function updateBackButtonVisibility() {
    const backButton = document.getElementById("backBtn");
    backButton.style.display = subtreeHistory.length > 1 ? "inline-block" : "none";
}

renderTree(treeData);
updateBackButtonVisibility();
document.getElementById("backBtn").addEventListener("click", goBackTree);
</script>


</body>
</html>
