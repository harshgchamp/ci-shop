<style>

    .sitemap-wrapper {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-bottom: 80px;
      max-width: 100%;
      margin-left: auto;
      margin-right: auto;
    }

    /* Node + connector pair */
    .item {
      display: flex;
      flex-direction: column;
      align-items: center;
      flex: 0 0 auto;
    }
    .connector-vertical {
      height: 30px;
      width: 2px;
      background: #888;
      margin: 0 auto 6px;
      flex: 0 0 auto;
    }

    .node {
      padding: 10px 16px;
      margin: 10px auto;
      border: 1px solid #ccc;
      border-radius: 6px;
      background: #fff;
      box-shadow: 0 3px 6px rgba(0,0,0,0.1);
      text-align: center;
      min-width: 180px;
      font-size: 12px;
      font-weight: 500;
      position: relative;
      z-index: 2;
      white-space: nowrap;
    }
    .node a {
      color: inherit;
      text-decoration: none;
      display: block;
    }
    .node a:hover { color: #0066cc; }

    /* Single-row layout with horizontal scroll */
    .horizontal-scroller {
      position: relative;
      width: 100%;
      overflow-x: auto;                /* horizontal scroll */
      overflow-y: hidden;
      -webkit-overflow-scrolling: touch;
      padding-bottom: 12px;
      /* subtle edge fade hint (optional; ignored if unsupported) */
      mask-image: linear-gradient(to right, transparent 0, black 24px, black calc(100% - 24px), transparent 100%);
    }
    .horizontal-scroller::-webkit-scrollbar { height: 8px; }
    .horizontal-scroller::-webkit-scrollbar-thumb { background: #c9c9c9; border-radius: 8px; }
    .horizontal-scroller::-webkit-scrollbar-track { background: #eee; }

    .horizontal-group {
      display: flex;
      flex-wrap: nowrap;                /* one row only */
      align-items: flex-start;
      gap: 50px;
      position: relative;
      padding-top: 30px;               /* room for the line */
      width: max-content;              /* expand to fit all columns */
    }

    .horizontal-line {
      position: absolute;
      top: 0;
      left: 0;
      height: 2px;
      width: 100%;
      background: #888;
      z-index: 1;
    }

    .column {
      display: flex;
      flex-direction: column;
      align-items: center;
      position: relative;
      flex: 0 0 auto;                  /* keep columns side-by-side */
    }

    .sub-branch {
      display: flex;
      flex-direction: column;
      align-items: center;
    }
    .sub-branch .item .node { margin: 10px 0; }
  </style>

<div class="sitemap-wrapper">

    <!-- Top: Home -->
    <div class="item">
        <div class="node" style="background:#f15a29;color:#fff;border-color:#f15a29;">
            <a href="/">Home Page</a>
        </div>
    </div>

    <!-- Mid connector from Home to the row (optional visual link) -->
    <div class="connector-vertical"></div>

    <!-- SCROLL CONTAINER -->
    <div class="horizontal-scroller">
        <div class="horizontal-group">
            <div class="horizontal-line"></div>

            <!-- Entrance Exams -->
            <div class="column">
                <div class="item">
                    <div class="node" style="background:#f15a29;color:#fff;border-color:#f15a29;">
                        <a href="https://www.gkwizard.com/entrance-exams">Entrance Exams</a>
                    </div>
                </div>

                <div class="sub-branch">
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node" style="background:#d9d9d9;border-color:#4d4d4d;">
                            <a href="https://www.gkwizard.com/entrance-exams/engineering">Engineering Entrance Exams</a>
                        </div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/entrance-exams/medical">Medical Entrance Exams</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/entrance-exams/mba">MBA Entrance Exams</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/entrance-exams/mca">MCA Entrance Exams</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/entrance-exams/hotel-management">Hotel Management Entrance Exams</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/entrance-exams/b-arch">B.Arch Entrance Exams</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/entrance-exams/law">Law Entrance Exams</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/entrance-exams/bba-bbm">BBA/BBM Entrance Exams</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/entrance-exams/bca">BCA Entrance Exams</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/entrance-exams/bsc-msc">B.Sc/M.Sc Entrance Exams</a></div>
                    </div>
                </div>
            </div>

            <!-- Government Jobs -->
            <div class="column">
                <div class="item">
                    <div class="node" style="background:#f15a29;color:#fff;border-color:#f15a29;">
                        <a href="https://www.gkwizard.com/government-jobs">Government Jobs</a>
                    </div>
                </div>

                <div class="sub-branch">
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/bank-recruitment">Bank Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/ssc-recruitment">SSC Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/railway-recruitment">Railway Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/police-recruitment">Police Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/post-office-recruitment">Post Office Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/indian-army-recruitment">Indian Army Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/indian-navy-recruitment">Indian Navy Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/air-force-recruitment">Air Force Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/bsnl-recruitment">BSNL Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/insurance-recruitment">Insurance Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/teaching-recruitment">Teaching Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/psu-recruitment">PSU Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/upsc-recruitment">UPSC Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/dmrc-recruitment">DMRC Jobs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/government-jobs/bmrc-recruitment">BMRC Jobs</a></div>
                    </div>
                </div>
            </div>

            <!-- Govt Jobs by Education -->
            <div class="column">
                <div class="item">

                    <div class="node" style="background:#f15a29;color:#fff;border-color:#f15a29;">Govt Jobs by Education</div>
                </div>

                <div class="sub-branch">
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-10th">Govt Jobs After 10th</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-12th">Govt Jobs After 12th</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-iti">Govt Jobs After ITI</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-diploma">Govt Jobs After Diploma</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-graduation">Govt Jobs After Graduation</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-b-pharma">Govt Jobs After B.Pharma</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-b-ed">Govt Jobs After B.Ed</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-bcom">Govt Jobs After B.Com</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-b-sc">Govt Jobs After B.Sc</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-bca">Govt Jobs After BCA</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-llb">Govt Jobs After LLB</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-be-b-tech">Govt Jobs After BE/B.Tech</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-bds">Govt Jobs After BDS</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-post-graduation">Govt Jobs After Post Graduation</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-me-m-tech">Govt Jobs After ME/M.Tech</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-mca">Govt Jobs After MCA</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-mbbs">Govt Jobs After MBBS</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-mba-pgdbm">Govt Jobs After MBA/PGDBM</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-m-sc">Govt Jobs After M.Sc</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-after-llm">Govt Jobs After LLM</a></div>
                    </div>
                </div>
            </div>

            <!-- State-Wise Govt Jobs -->
            <div class="column">
                <div class="item">

                    <div class="node" style="background:#f15a29;color:#fff;border-color:#f15a29;">State-Wise Govt Jobs</div>
                </div>

                <div class="sub-branch">
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-mizoram">Govt Jobs in Mizoram</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-meghalaya">Govt Jobs in Meghalaya</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-manipur">Govt Jobs in Manipur</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-maharashtra">Govt Jobs in Maharashtra</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-madhya-pradesh">Govt Jobs in Madhya Pradesh</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-kerala">Govt Jobs in Kerala</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-karnataka">Govt Jobs in Karnataka</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-jharkhand">Govt Jobs in Jharkhand</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-jammu-and-kashmir">Govt Jobs in Jammu and Kashmir</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-himachal-pradesh">Govt Jobs in Himachal Pradesh</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-gujarat">Govt Jobs in Gujarat</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-haryana">Govt Jobs in Haryana</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-goa">Govt Jobs in Goa</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-chhattisgarh">Govt Jobs in Chhattisgarh</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-delhi">Govt Jobs in Delhi</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-bihar">Govt Jobs in Bihar</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-assam">Govt Jobs in Assam</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-arunachal-pradesh">Govt Jobs in Arunachal Pradesh</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-andhra-pradesh">Govt Jobs in Andhra Pradesh</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-telangana">Govt Jobs in Telangana</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-west-bengal">Govt Jobs in West Bengal</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-uttar-pradesh">Govt Jobs in Uttar Pradesh</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-uttarakhand">Govt Jobs in Uttarakhand</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-tripura">Govt Jobs in Tripura</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-tamil-nadu">Govt Jobs in Tamil Nadu</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-sikkim">Govt Jobs in Sikkim</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-rajasthan">Govt Jobs in Rajasthan</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-punjab">Govt Jobs in Punjab</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-odisha">Govt Jobs in Odisha</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/tags/govt-jobs-in-nagaland">Govt Jobs in Nagaland</a></div>
                    </div>
                </div>
            </div>

            <!-- General Knowledge -->
            <div class="column">
                <div class="item">

                    <div class="node" style="background:#f15a29;color:#fff;border-color:#f15a29;">
                        <a href="https://www.gkwizard.com/mcqs/general-knowledge">General Knowledge</a>
                    </div>
                </div>

                <div class="sub-branch">
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/awards-honours-gk-questions">Awards and Honours</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/banking-finance-gk-questions">Banking & Finance GK</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/books-authors-gk-questions">Books & Authors</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/general-science-gk-questions">General Science</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/important-days-dates-gk-questions">Important Days & Dates</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/indian-constitution-gk-questions">Indian Constitution</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/indian-culture-gk-questions">Indian Culture</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/indian-defence-gk-questions">Indian Defence</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/indian-economy-gk-questions">Indian Economy</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/indian-geography-gk-questions">Indian Geography</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/indian-history-gk-questions">Indian History</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/indian-space-isro-gk-questions">Indian Space & ISRO</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/inventions-gk-questions">Inventions</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/pet-animals-gk-questions">Pet Animals</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/sports-gk-questions">Sports</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/state-wise-gk-questions">State-wise GK</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/ancient-indian-history-gk-questions">Ancient Indian History</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/medieval-indian-history-gk-questions">Medieval Indian History</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/modern-indian-history-gk-questions">Modern Indian History</a></div>
                    </div>
                </div>
            </div>

            <!-- Himachal Pradesh GK -->
            <div class="column">
                <div class="item">

                    <div class="node" style="background:#f15a29;color:#fff;border-color:#f15a29;">
                        <a href="https://www.gkwizard.com/mcqs/himachal-pradesh-gk-questions">Himachal Pradesh GK</a>
                    </div>
                </div>

                <div class="sub-branch">
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-climate-gk-questions">Climate of Himachal Pradesh</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-customs-traditions-gk-questions">Customs and Traditions</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-fairs-festivals-gk-questions">Fairs and Festivals of Himachal Pradesh</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-famous-personalities-gk-questions">Famous Personalities of Himachal Pradesh</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-temples-religious-places-gk-questions">Famous Temples & Religious Places</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-glaciers-wetland-gk-questions">Glaciers and Wetland GK</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-history-gk-questions">History of Himachal Pradesh</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-important-days-dates-gk-questions">Important Days and Dates</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-location-boundaries-gk-questions">Location & Boundaries</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-universities-institutes-gk-questions">Major Universities & Institutes</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-monasteries-gk-questions">Monasteries</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-mountains-valleys-passes-gk-questions">Mountain Ranges, Valleys and Passes</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-museums-art-galleries-gk-questions">Museums & Art Galleries</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-national-parks-wildlife-gk-questions">National Parks & Wildlife Sanctuaries</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-palaces-gk-questions">Palaces</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-panchayati-raj-gk-questions">Panchayati Raj System</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-rivers-lakes-gk-questions">Rivers & Lakes</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-folk-dances-drama-gk-questions">Folk Dances and Drama</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-funeral-customs-gk-questions">Funerals Customs</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/hp-marriage-customs-gk-questions">Marriage Customs</a></div>
                    </div>
                </div>
            </div>

            <!-- Computers & IT -->
            <div class="column">
                <div class="item">

                    <div class="node" style="background:#f15a29;color:#fff;border-color:#f15a29;">
                        <a href="https://www.gkwizard.com/mcqs/computers-gk-questions">Computers & IT</a>
                    </div>
                </div>

                <div class="sub-branch">
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/computer-fundamentals-gk-questions">Computer Fundamentals</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/operating-system-gk-questions">Operating System</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/ms-word-gk-questions">MS Word</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/ms-excel-gk-questions">MS Excel</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/c-programming-gk-questions">C Programming</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/database-gk-questions">Database</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/data-structures-and-algorithms-gk-questions">Data Structures and Algorithms</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/mcqs/computer-networking-gk-questions">Computer Networking</a></div>
                    </div>
                </div>
            </div>

            <!-- Others -->
            <div class="column">
                <div class="item">

                    <div class="node" style="background:#f15a29;color:#fff;border-color:#f15a29;">Others</div>
                </div>

                <div class="sub-branch">
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/contact-us">Contact Us</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/about-us">About Us</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/advertise-with-us">Advertise With Us</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/privacy-policy">Privacy Policy</a></div>
                    </div>
                    <div class="item">
                        <div class="connector-vertical"></div>
                        <div class="node"><a href="https://www.gkwizard.com/disclaimer">Disclaimer</a></div>
                    </div>
                </div>
            </div>

        </div><!-- /.horizontal-group -->
    </div><!-- /.horizontal-scroller -->
</div>