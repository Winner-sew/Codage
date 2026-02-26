document.addEventListener('DOMContentLoaded', () => {

    const sequenceInput = document.querySelector('input[name="sequence"]');
    const resultContainer = document.getElementById('syntheseResult');

    const buttons = {
        synthese: document.querySelector('button[name="synthese"]'),
        transcription: document.querySelector('button[name="transcription"]'),
        mutation: document.querySelector('button[name="mutation"]')
    };

const themeBtn = document.getElementById('themeToggle');

    themeBtn.addEventListener('click', () => {
        document.body.classList.toggle('light'); // ajoute/enlève la classe "light"
        document.body.classList.toggle('dark');  // ajoute/enlève la classe "dark"
    });

    const progressContainer = document.getElementById('progressContainer');
    const progressBar = document.getElementById('progressBar');

    const colors = {A:'red', T:'blue', G:'green', C:'orange'};

    function colorSequence(seq){
        return seq.split('').map(b => `<span style="color:${colors[b] || 'white'}; font-weight:bold;">${b}</span>`).join('');
    }

    function complement(seq){
        const map = {A:'T', T:'A', G:'C', C:'G'};
        return seq.split('').map(b => map[b] || b).join('');
    }

    function transcription(seq){
        return seq.replace(/T/g,'U');
    }

    function mutation(seq){
        const bases = ['A','T','G','C'];
        const arr = seq.split('');
        const index = Math.floor(Math.random() * arr.length);
        let newBase = bases[Math.floor(Math.random() * 4)];
        while(newBase === arr[index]) newBase = bases[Math.floor(Math.random() * 4)];
        arr[index] = newBase;
        return arr.join('');
    }

    function gcPercent(seq){
        const gc = seq.split('').filter(b => b==='G'||b==='C').length;
        return Math.round((gc / seq.length)*100) + '%';
    }

    function handleAction(action){
        const seq = sequenceInput.value.toUpperCase();
        if(seq==='') return;

        if(action==='synthese'){
            progressContainer.style.display = 'block';
            progressBar.style.width = '0%';
            let width = 0;
            const interval = setInterval(()=>{
                if(width>=100){
                    clearInterval(interval);
                    const result = complement(seq);
                    resultContainer.innerHTML = colorSequence(result) + `<br><small>Pourcentage GC : ${gcPercent(result)}</small>`;
                } else {
                    width+=1;
                    progressBar.style.width = width+'%';
                }
            },50);
        }
        else if(action==='transcription'){
            const result = transcription(seq);
            resultContainer.innerHTML = colorSequence(result);
        }
        else if(action==='mutation'){
            const result = mutation(seq);
            resultContainer.innerHTML = colorSequence(result) + `<br><small>Pourcentage GC : ${gcPercent(result)}</small>`;
        }
    }

    // Ajouter les écouteurs
    buttons.synthese.addEventListener('click', e=>{ e.preventDefault(); handleAction('synthese'); });
    buttons.transcription.addEventListener('click', e=>{ e.preventDefault(); handleAction('transcription'); });
    buttons.mutation.addEventListener('click', e=>{ e.preventDefault(); handleAction('mutation'); });
    

    const libraryItems = document.querySelectorAll('#library li');
libraryItems.forEach(item=>{
    item.addEventListener('click', ()=>{
        const seq = item.dataset.seq;
        sequenceInput.value = seq;
    });
});


});