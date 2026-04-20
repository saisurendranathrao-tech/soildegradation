document.getElementById('soilCheckerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get values
    const color = document.getElementById('color').value;
    const texture = document.getElementById('texture').value;
    const worms = document.getElementById('worms').value;
    const water = document.getElementById('water').value;
    const landuse = document.getElementById('landuse').value;
    
    // Check if all questions answered
    if (!color || !texture || !worms || !water || !landuse) {
        alert('Please answer all questions before checking soil health.');
        return;
    }
    
    // Calculate score
    let score = 0;
    const maxScore = 100;
    
    // Color (max 20 points)
    if (color === 'good') score += 20;
    else if (color === 'moderate') score += 10;
    else score += 0;
    
    // Texture (max 20 points)
    if (texture === 'good') score += 20;
    else if (texture === 'moderate') score += 10;
    else score += 0;
    
    // Worms (max 20 points)
    if (worms === 'good') score += 20;
    else if (worms === 'moderate') score += 10;
    else score += 0;
    
    // Water absorption (max 20 points)
    if (water === 'good') score += 20;
    else if (water === 'moderate') score += 10;
    else score += 0;
    
    // Land use (max 20 points)
    if (landuse === 'good') score += 20;
    else if (landuse === 'moderate') score += 10;
    else score += 0;
    
    // Display results
    document.getElementById('score').textContent = score;
    
    const ratingDiv = document.getElementById('rating');
    const recommendationsDiv = document.getElementById('recommendations');
    
    if (score >= 80) {
        ratingDiv.innerHTML = '<h4>Excellent! 🌟 Your soil is very healthy!</h4>';
        recommendationsDiv.innerHTML = '<p>Keep up the great work! Maintain practices like adding organic matter and avoiding chemicals.</p>';
    } else if (score >= 60) {
        ratingDiv.innerHTML = '<h4>Good 👍 Your soil is moderately healthy.</h4>';
        recommendationsDiv.innerHTML = '<p>Suggestions: Increase compost application, reduce tillage, and plant cover crops during off-seasons.</p>';
    } else if (score >= 40) {
        ratingDiv.innerHTML = '<h4>Fair ⚠️ Your soil shows signs of degradation.</h4>';
        recommendationsDiv.innerHTML = '<p>Immediate actions: Start composting, implement crop rotation, reduce chemical use, and plant native vegetation.</p>';
    } else {
        ratingDiv.innerHTML = '<h4>Poor 🚨 Your soil is significantly degraded.</h4>';
        recommendationsDiv.innerHTML = '<p>Critical actions needed: Stop intensive farming, add large amounts of organic matter, consider land rest period, consult local agricultural extension office for rehabilitation plan.</p>';
    }
    
    document.getElementById('result').style.display = 'block';
    document.getElementById('soilCheckerForm').style.display = 'none';
});

function resetChecker() {
    document.getElementById('soilCheckerForm').reset();
    document.getElementById('soilCheckerForm').style.display = 'block';
    document.getElementById('result').style.display = 'none';
}