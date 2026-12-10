/* IBP Nigeria site search: client-side index. Exposes window.IBP_SEARCH(query) */
(function(){
  var PDF='assets/governor.pdf';
  var PAGES=[
    {title:'Home',section:'IBP Nigeria',url:'index.html',kw:'institute of business psychology of nigeria homepage vision foremost business psychology institute in africa'},
    {title:'About IBP',section:'About Us',url:'about-us.html',kw:'interdisciplinary psychology management leadership organisational behaviour behavioural economics coaching psychology evidence-based management workplace performance vision mission'},
    {title:'President’s message',section:'About Us',url:'presidents-message.html',kw:'president message welcome'},
    {title:'Our history',section:'About Us',url:'our-history-2.html',kw:'history background founded'},
    {title:'Who we are',section:'About Us',url:'who-we-are.html',kw:'about team institute'},
    {title:'Board members',section:'About Us',url:'board-members-2.html',kw:'board directors governance leadership'},
    {title:'Domains of practice',section:'About Us',url:'domains-of-practice-2.html',kw:'general business psychology organisational development workplace behaviour professional ethics psychological governance marketing psychology consumer behaviour change management diversity equity inclusion DEI strategic business design value creation applied research evidence-based practice organisational consulting HR strategy executive coaching leadership development behavioural economics strategic decision science'},
    {title:'Contact IBP',section:'About Us',url:'contact-ibp.html',kw:'contact us phone address lagos abuja email enquiries registered office 07077157386 09090472881'},
    {title:'International advisory members',section:'About Us',url:'index.html#advisors',kw:'advisors advisory members international'},
    {title:'Roger Bradburn',section:'International advisory members',url:'dr-roger-bradburn.html',kw:'dr roger bradburn advisor'},
    {title:'Nigel Nicholson',section:'International advisory members',url:'nigel-nicholson.html',kw:'nigel nicholson advisor'},
    {title:'Rob Briner',section:'International advisory members',url:'professor-rob-briner.html',kw:'professor rob briner advisor evidence-based'},
    {title:'Mervyn Pilley',section:'International advisory members',url:'mervyn-pilley.html',kw:'mervyn pilley advisor'},
    {title:'Chris D. Jacobs',section:'International advisory members',url:'prof-chris-d-jacobs.html',kw:'professor chris jacobs advisor'},

    {title:'Membership categories',section:'Membership',url:'membership.html',kw:'levels of membership fellow FIBP full member MIBP associate AIBP graduate GIBP eligibility post-nominal titles'},
    {title:'Levels of membership',section:'Membership',url:'index.html#membership',kw:'graduate associate full fellow apply'},
    {title:'Fellow Membership (FIBP)',section:'Membership',url:'index.html#member-fellow',kw:'fellow distinguished professionals 15 years'},
    {title:'Full Membership (MIBP)',section:'Membership',url:'index.html#member-full',kw:'full member experienced professionals'},
    {title:'Associate Membership (AIBP)',section:'Membership',url:'index.html#member-associate',kw:'associate early-career professionals'},
    {title:'Graduate Member (GIBP)',section:'Membership',url:'index.html#member-graduate',kw:'graduate recent graduates NYSC'},
    {title:'Benefits of IBP',section:'Membership',url:'benefits-of-ibp.html',kw:'benefits certificate of membership professional letters networking publications meetings workshops conference job register recruitment certification'},
    {title:'Application form',section:'Membership',url:'application-form.html',kw:'apply register join application membership'},

    {title:'Executive Conversion Programme',section:'Executive Conversion',url:'executive-conversion.html',kw:'executive conversion programme applied business psychology executive professional diploma full professional membership MIBP 8 weekends live virtual classes 2027 cohort induction lagos instalments fees 190000 no psychology degree required'},
    {title:'CBPsychol®',section:'CBPsychol®',url:'level-7-qualification.html',kw:'certified business psychologist level 7 diploma postgraduate modules 12 months online viva certification entry requirements target audience'},
    {title:'CBPsychol® Conversion Programme',section:'CBPsychol®',url:'qualifications.html',kw:'assessment process portfolio applied practice case studies independent assessment final interview induction'},
    {title:'NYSC Programme',section:'CBPsychol®',url:'nysc-programme.html',kw:'NYSC professional certificate business psychology corps members graduates state programme coordinators employability graduate membership GIBP'},
    {title:'CBPsychol® Governance & Certification Framework (PDF)',section:'CBPsychol®',url:PDF,kw:'governance framework certification pdf download'},
    {title:'Privacy',section:'CBPsychol®',url:'privacy.html',kw:'privacy data protection'},
    {title:'Certified Business Psychologist (CBPsychol®)',section:'Home',url:'index.html#cbpsychol',kw:'membership benefits credential trademarked registry certified professionals'},
    {title:'Faq',section:'CBPsychol®',url:'faq.html',kw:'frequently asked questions FAQs nine modules who is designed for degree psychology background portfolio interview deferred'},

    {title:'Consulting Services',section:'Consulting Services',url:'consulting-services.html',kw:'applied psychology sustainable business solutions book a consultation request proposal who we serve corporations SMEs government ministries NGOs educational institutions consultingservices@theibpnigeria.org'},
    {title:'Strategic Value Creation and Innovation',section:'Consulting Services',url:'index.html#consult-value',kw:'value alignment audits behavioural strategy development innovation psychology workshops'},
    {title:'Workplace Engagement & Behavioural Consulting',section:'Consulting Services',url:'index.html#consult-engagement',kw:'employee engagement assessments change readiness diagnostics behavioural consulting interventions motivation resilience psychological safety'},
    {title:'Leadership Development & Coaching',section:'Consulting Services',url:'index.html#consult-leadership',kw:'psychometric leadership profiling executive coaching programmes strategic planning'},
    {title:'Diversity, Inclusion & Cultural Transformation',section:'Consulting Services',url:'index.html#consult-diversity',kw:'bias-awareness inclusive leadership training culture audits inclusive policy design organisational change consulting'},
    {title:'Consumer and Market Psychology',section:'Consulting Services',url:'index.html#consult-consumer',kw:'behavioural insights branding sales consumer decision-making market segmentation'},
    {title:'Ethical Practice & Governance Consulting',section:'Consulting Services',url:'index.html#consult-ethics',kw:'ethics training HR leadership conflict of interest compliance frameworks ethical leadership advisory'},
    {title:'Organisational Research & Data Interpretation',section:'Consulting Services',url:'index.html#consult-research',kw:'survey design analysis workforce data analytics research-for-policy strategy advisory'},

    {title:'Reciprocal Arrangement',section:'Reciprocal Arrangement',url:'centres.html',kw:'CIMS Chartered Institute of Management Specialists CEBMa Center for Evidence-Based Management partners'},
    {title:'Career Opportunities',section:'Career Opportunities',url:'career-opportunities.html',kw:'jobs roles human resources executive market research analyst industrial counselor marketing executive industrial-organizational psychologist corporate consultant human factors specialist customer relationship recruitment training employee retention professional development coach change management sales representative'},

    {title:'About IBP (home page section)',section:'Home',url:'index.html#about',kw:'interdisciplinary field our vision'},
    {title:'Understanding Human Behaviour at Work (video)',section:'Home',url:'index.html#video',kw:'video youtube watch'},
    {title:'Domains of practice (home page section)',section:'Home',url:'index.html#domains',kw:'ten domains'},

    {title:'Policies and privacy',section:'Site navigation',url:'policies-and-procedures.html',kw:'policies procedures privacy'},
    {title:'Terms and conditions',section:'Site navigation',url:'terms-and-conditions.html',kw:'terms conditions'},
    {title:'Website disclaimer',section:'Site navigation',url:'website-disclaimer.html',kw:'disclaimer'},
    {title:'About cookies',section:'Site navigation',url:'about-cookies.html',kw:'cookies'}
  ];

  function norm(s){return s.toLowerCase().replace(/®/g,'').replace(/[’']/g,'').replace(/&amp;/g,'&');}

  window.IBP_SEARCH=function(query){
    var terms=norm(query).split(/[^a-z0-9@.&-]+/).filter(function(t){return t.length>0});
    if(!terms.length)return [];
    var out=[];
    PAGES.forEach(function(p){
      var title=norm(p.title),sec=norm(p.section),kw=norm(p.kw),score=0,ok=true;
      terms.forEach(function(t){
        var s=0;
        if(title.indexOf(t)===0)s=12;
        else if(title.indexOf(t)>-1)s=8;
        else if(sec.indexOf(t)>-1)s=4;
        else if(kw.indexOf(t)>-1)s=2;
        if(!s)ok=false;score+=s;
      });
      if(ok)out.push({p:p,score:score});
    });
    out.sort(function(a,b){return b.score-a.score});
    return out.map(function(o){return o.p});
  };
})();
