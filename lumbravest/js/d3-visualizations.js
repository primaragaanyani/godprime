/**
 * ===================================
 * D3.JS VISUALIZATIONS
 * ===================================
 */

function initD3Visualizations() {
    if (typeof d3 === 'undefined') {
        console.log('⚠️ D3 not loaded, skipping visualizations');
        return;
    }
    
    console.log('✅ D3 Visualizations Initialized');
    
    // Initialize passport graph
    initPassportGraph();
    
    // Initialize network graphs for value chain
    initNetworkGraphs();
}

function initPassportGraph() {
    const container = document.getElementById('passport-graph');
    if (!container) return;
    
    const width = container.clientWidth || 400;
    const height = 400;
    
    const svg = d3.select('#passport-graph')
        .append('svg')
        .attr('width', width)
        .attr('height', height)
        .attr('viewBox', `0 0 ${width} ${height}`);
    
    // Create nodes for capability graph
    const nodes = [
        { id: 'center', x: width / 2, y: height / 2, r: 30, color: '#22c55e' },
        { id: 'capacity', x: width / 2 - 100, y: height / 2 - 80, r: 20, color: '#4ade80' },
        { id: 'location', x: width / 2 + 100, y: height / 2 - 80, r: 20, color: '#4ade80' },
        { id: 'trust', x: width / 2 - 120, y: height / 2 + 60, r: 20, color: '#86efac' },
        { id: 'capability', x: width / 2 + 120, y: height / 2 + 60, r: 20, color: '#86efac' },
        { id: 'opportunity', x: width / 2, y: height / 2 - 120, r: 25, color: '#fbbf24' }
    ];
    
    const links = [
        { source: 'center', target: 'capacity' },
        { source: 'center', target: 'location' },
        { source: 'center', target: 'trust' },
        { source: 'center', target: 'capability' },
        { source: 'center', target: 'opportunity' }
    ];
    
    // Draw links
    svg.selectAll('.link')
        .data(links)
        .enter()
        .append('line')
        .attr('x1', d => nodes.find(n => n.id === d.source).x)
        .attr('y1', d => nodes.find(n => n.id === d.source).y)
        .attr('x2', d => nodes.find(n => n.id === d.target).x)
        .attr('y2', d => nodes.find(n => n.id === d.target).y)
        .attr('stroke', 'rgba(34, 197, 94, 0.4)')
        .attr('stroke-width', 2);
    
    // Draw nodes
    const nodeGroups = svg.selectAll('.node-group')
        .data(nodes)
        .enter()
        .append('g')
        .attr('class', 'node-group');
    
    nodeGroups.append('circle')
        .attr('cx', d => d.x)
        .attr('cy', d => d.y)
        .attr('r', d => d.r)
        .attr('fill', d => d.color)
        .attr('opacity', 0.8);
    
    // Add labels
    nodeGroups.append('text')
        .attr('x', d => d.x)
        .attr('y', d => d.y + 4)
        .attr('text-anchor', 'middle')
        .attr('font-size', '10px')
        .attr('fill', '#0a1f0d')
        .attr('font-weight', 'bold')
        .text(d => d.id.charAt(0).toUpperCase());
    
    // Animate on scroll
    nodeGroups.each(function(d, i) {
        d3.select(this)
            .attr('opacity', 0)
            .transition()
            .delay(i * 100)
            .duration(600)
            .attr('opacity', 1);
    });
}

function initNetworkGraphs() {
    // Network Graph
    createNetworkVisualization('network-graph', 'network');
    
    // Adaptive Graph
    createNetworkVisualization('adaptive-graph', 'adaptive');
    
    // Orchestration Graph
    createNetworkVisualization('orchestration-graph', 'orchestration');
}

function createNetworkVisualization(containerId, type) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    const width = container.clientWidth || 300;
    const height = 120;
    
    const svg = d3.select(`#${containerId}`)
        .append('svg')
        .attr('width', width)
        .attr('height', height)
        .attr('viewBox', `0 0 ${width} ${height}`);
    
    // Generate nodes based on type
    let nodes, links;
    
    if (type === 'network') {
        nodes = generateNetworkNodes(6, width, height);
        links = generateNetworkLinks(nodes, 0.3);
    } else if (type === 'adaptive') {
        nodes = generateNetworkNodes(8, width, height);
        links = generateNetworkLinks(nodes, 0.5);
    } else {
        nodes = generateNetworkNodes(10, width, height);
        links = generateNetworkLinks(nodes, 0.7);
    }
    
    // Draw links
    svg.selectAll('.link')
        .data(links)
        .enter()
        .append('line')
        .attr('x1', d => d.source.x)
        .attr('y1', d => d.source.y)
        .attr('x2', d => d.target.x)
        .attr('y2', d => d.target.y)
        .attr('stroke', type === 'orchestration' ? '#22c55e' : 'rgba(34, 197, 94, 0.3)')
        .attr('stroke-width', type === 'orchestration' ? 2 : 1)
        .attr('opacity', type === 'orchestration' ? 0.8 : 0.4);
    
    // Draw nodes
    svg.selectAll('.node')
        .data(nodes)
        .enter()
        .append('circle')
        .attr('cx', d => d.x)
        .attr('cy', d => d.y)
        .attr('r', type === 'orchestration' ? 5 : 3)
        .attr('fill', type === 'orchestration' ? '#22c55e' : '#4ade80')
        .attr('opacity', 0.8);
}

function generateNetworkNodes(count, width, height) {
    const nodes = [];
    const padding = 20;
    
    for (let i = 0; i < count; i++) {
        nodes.push({
            id: i,
            x: padding + Math.random() * (width - padding * 2),
            y: padding + Math.random() * (height - padding * 2)
        });
    }
    
    return nodes;
}

function generateNetworkLinks(nodes, connectionProbability) {
    const links = [];
    
    for (let i = 0; i < nodes.length; i++) {
        for (let j = i + 1; j < nodes.length; j++) {
            if (Math.random() < connectionProbability) {
                links.push({
                    source: nodes[i],
                    target: nodes[j]
                });
            }
        }
    }
    
    return links;
}

// Animate graphs on scroll
function animateGraphsOnScroll() {
    const graphs = document.querySelectorAll('[id$="-graph"]');
    
    graphs.forEach(graph => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.5 });
        
        observer.observe(graph);
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', animateGraphsOnScroll);
} else {
    animateGraphsOnScroll();
}
