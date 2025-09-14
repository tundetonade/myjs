

        <main>
            <div>
                <h2>HOW TO CHANGE CONTENT WITH BUTTON</h2>
                <div id="change_div"> Please, help me click the appropriate period of the day</div>
            <button type="button" onclick="change()">morning </button>
              <button type="button" onclick="change2()">afternoon </button>
              <button type="button" onclick="change3()">evening </button>
            </div>

            <div>
                <h2>HOW TO DISPLAY OR HIDE A CONTENT</h2>
                <div id="hidden_div" style="display: none;"> <script>Date();</script> </div>
            <button type="button" onclick="toggleHidden()">what is the time</button>
              
            </div>
             <div>
                <h2>HOW TO CHANGE ELEMENT ATTRIBUTE</h2>
                <div id="change_attribute"> some attribute will change</div>
            <button type="button" onclick="change_attr()">change it </button>
              
            </div>
            
        </main>
        <script src="<?=ROOT?>/assets/js/script.js" defer></script>
         
    </body>
</html>
