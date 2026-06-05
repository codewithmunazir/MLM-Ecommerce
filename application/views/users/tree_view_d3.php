<?php include('uheader.php'); ?>
<?php include('usidebar.php'); ?>

<div class="tree-center">
  <svg id="treeSvg" class="responsive-svg"></svg>
</div>

<div id="tooltip" class="tooltip"></div>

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
    background: #333;
    color: #fff;
    border-radius: 8px;
    font-size: 14px;
    display: none;
}
</style>

<script src="https://d3js.org/d3.v7.min.js"></script>
<script>
const data = <?= json_encode($tree, JSON_PRETTY_PRINT); ?>;

const svg = d3.select("#treeSvg");
const width = window.innerWidth;
const height = 600;

const g = svg.append("g").attr("transform", `translate(${width / 2},50)`);

const treeLayout = d3.tree().size([width - 100, height - 100]);
const root = d3.hierarchy(data);
treeLayout(root);

// Draw links
g.selectAll("path")
  .data(root.links())
  .enter()
  .append("path")
  .attr("d", d3.linkVertical()
    .x(d => d.x - width/2)
    .y(d => d.y))
  .attr("stroke", "#999")
  .attr("fill", "none");

// Draw nodes
const node = g.selectAll("g.node")
  .data(root.descendants())
  .enter()
  .append("g")
  .attr("class", "node")
  .attr("transform", d => `translate(${d.x - width/2},${d.y})`);

node.append("circle")
  .attr("r", 25)
  .attr("fill", d => d.data.user_id.includes("Empty") ? "#eee" : (d.data.istopup == 1 ? "green" : "orange"))
  .attr("stroke", "#333");

node.append("text")
  .attr("dy", 5)
  .attr("text-anchor", "middle")
  .text(d => d.data.user_id)
  .style("font-size", "12px")
  .style("fill", "#000");
</script>
