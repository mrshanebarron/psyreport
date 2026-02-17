<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Session;
use App\Models\Report;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Dr. Sarah Mitchell',
            'email' => 'dr.mitchell@psyreport.demo',
            'password' => bcrypt('password'),
        ]);

        // Session 1 — Initial Psychological Evaluation (completed with signed report)
        $s1 = Session::create([
            'client_name' => 'James R. Whitfield',
            'client_id_code' => 'JRW-2026-0041',
            'session_date' => '2026-02-10',
            'duration_minutes' => 90,
            'session_type' => 'initial_eval',
            'clinician' => 'Dr. Sarah Mitchell',
            'status' => 'completed',
            'transcript' => "Clinician: Good morning, James. Thank you for coming in today. Can you tell me a little about what brought you here?\n\nClient: My wife suggested I come. I've been having trouble sleeping for about three months now. I wake up around 2 or 3 AM and can't get back to sleep. During the day I feel irritable, and I've been snapping at my kids, which isn't like me.\n\nClinician: I'm sorry to hear that. Has anything significant changed in your life recently?\n\nClient: I was passed over for a promotion at work in November. I've been with the company twelve years. The person who got it has been there three. I know I shouldn't let it get to me, but...\n\nClinician: It sounds like that was a significant blow to your sense of being valued. How has your mood been overall?\n\nClient: Low. Not all the time — weekends are okay when I'm busy with the kids. But Sunday evenings I start dreading Monday. I've called in sick twice this month, which I've never done before.\n\nClinician: Have you noticed changes in appetite or concentration?\n\nClient: Appetite is fine, maybe eating more actually. Concentration is shot. I used to read before bed — now I just stare at my phone. I started having a couple of beers in the evening to take the edge off. My wife noticed.\n\nClinician: How many drinks would you say you're having per week now compared to before?\n\nClient: Before, maybe two or three on a weekend. Now it's probably ten to twelve a week. I know that's not great.\n\nClinician: I appreciate your honesty. Have you had any thoughts of harming yourself?\n\nClient: No. Nothing like that. I have my kids. I just feel... stuck. Like I'm going through the motions.",
            'notes' => 'Client presents with adjustment disorder features following workplace disappointment. Sleep-onset insomnia with early morning awakening. Increased alcohol use as coping mechanism — monitor closely. No SI/HI. Good insight. Motivated by family relationships. Recommend CBT-I for sleep, explore workplace grievance processing. Consider PHQ-9 at follow-up.',
        ]);

        Report::create([
            'session_id' => $s1->id,
            'report_type' => 'psychological_evaluation',
            'title' => 'Initial Psychological Evaluation — Whitfield, James R.',
            'status' => 'signed',
            'summary' => 'Mr. Whitfield is a 38-year-old married male presenting with a 3-month history of insomnia, irritability, and occupational dissatisfaction following being passed over for a workplace promotion. He reports increased alcohol consumption (from 2-3 to 10-12 drinks/week) as a coping mechanism. No suicidal or homicidal ideation. Cognitive functions intact. Insight and judgment are good.',
            'clinical_impressions' => "Based on the clinical interview, psychometric screening, and behavioral observations, Mr. Whitfield meets criteria for Adjustment Disorder with Mixed Anxiety and Depressed Mood (F43.23). The onset is clearly linked to the occupational stressor in November 2025. His increased alcohol use is notable but does not yet meet criteria for Alcohol Use Disorder — however, it represents a maladaptive coping pattern that warrants monitoring.\n\nStrengths include strong family motivation, good insight into his behavioral changes, willingness to seek help, and no prior psychiatric history. Risk factors include escalating substance use, sleep deprivation affecting occupational functioning, and potential for chronic adjustment if not addressed.",
            'recommendations' => "1. Weekly individual therapy (CBT) focusing on cognitive restructuring around workplace identity and value\n2. CBT-I protocol for insomnia — sleep hygiene education and stimulus control\n3. Alcohol use monitoring — psychoeducation on the relationship between alcohol and sleep disruption\n4. PHQ-9 and AUDIT screening at 4-week follow-up\n5. Consider referral to psychiatry if depressive symptoms escalate or do not respond to therapy within 6-8 weeks\n6. Encourage couples session to address communication patterns around his mood changes",
            'sections' => [
                ['heading' => 'Identifying Information', 'content' => 'James R. Whitfield, 38-year-old Caucasian male. Married, two children (ages 6 and 9). Employed as senior analyst at a financial services firm for 12 years. Referred by spouse.'],
                ['heading' => 'Presenting Complaint', 'content' => 'Insomnia (3 months), irritability, occupational dissatisfaction, increased alcohol consumption. Onset coincides with being passed over for promotion.'],
                ['heading' => 'History of Present Illness', 'content' => 'Client reports early morning awakening (2-3 AM) with inability to return to sleep. Daytime irritability affecting family relationships. Two uncharacteristic sick days in the past month. Increased alcohol from 2-3 drinks/weekend to 10-12/week. Denies SI/HI. Appetite slightly increased. Concentration impaired.'],
                ['heading' => 'Mental Status Examination', 'content' => 'Appearance: Well-groomed, age-appropriate attire. Behavior: Cooperative, good eye contact, mild psychomotor restlessness. Speech: Normal rate and volume. Mood: "Stuck." Affect: Congruent, mildly constricted range. Thought Process: Linear, goal-directed. Thought Content: No delusions, no SI/HI. Cognition: Alert and oriented x4. Insight: Good. Judgment: Fair.'],
                ['heading' => 'Psychometric Results', 'content' => 'PHQ-9: 14 (Moderate Depression). GAD-7: 8 (Mild Anxiety). AUDIT: 9 (Hazardous drinking). ISI: 18 (Moderate Clinical Insomnia).'],
                ['heading' => 'Diagnostic Formulation', 'content' => 'Primary: Adjustment Disorder with Mixed Anxiety and Depressed Mood (F43.23). Rule out: Major Depressive Disorder, single episode. Monitor: Alcohol Use — currently hazardous but sub-threshold for AUD.'],
            ],
            'diagnoses' => [
                ['code' => 'F43.23', 'label' => 'Adjustment Disorder with Mixed Anxiety and Depressed Mood', 'primary' => true],
                ['code' => 'Z56.9', 'label' => 'Unspecified Problems Related to Employment', 'primary' => false],
            ],
            'risk_level' => 2,
            'risk_factors' => 'Increasing alcohol use, sleep deprivation, occupational stress',
            'signed_by' => 'Dr. Sarah Mitchell, Psy.D.',
            'signed_at' => '2026-02-11 14:30:00',
        ]);

        // Session 2 — Court-ordered evaluation (completed with signed report)
        $s2 = Session::create([
            'client_name' => 'Maria Elena Vasquez',
            'client_id_code' => 'MEV-2026-0042',
            'session_date' => '2026-02-12',
            'duration_minutes' => 120,
            'session_type' => 'court_ordered',
            'clinician' => 'Dr. Sarah Mitchell',
            'status' => 'completed',
            'transcript' => "Clinician: Ms. Vasquez, I want to make sure you understand the nature of today's evaluation. This was ordered by the court as part of your custody proceedings. The information you share may be included in my report to the court. Do you understand?\n\nClient: Yes. My lawyer explained it.\n\nClinician: Good. I want this to feel as comfortable as possible. Can you tell me about your current living situation?\n\nClient: I live in a two-bedroom apartment with my daughter, Lucia. She's seven. We moved there after the separation last June. It's small but it's ours. She has her own room.\n\nClinician: How has the transition been for Lucia?\n\nClient: She's been... she has some trouble at school. Her teacher says she's quiet now, which she never was before. She asks about her dad a lot. I try to keep things normal — same bedtime, same routine.\n\nClinician: And how are you managing emotionally through the separation?\n\nClient: I started therapy six months ago. I take my medication — sertraline, 100mg. I'm stable. I know the court has questions because of my hospitalization two years ago, but that was a different time. I wasn't on medication, the marriage was falling apart, and I wasn't sleeping.\n\nClinician: Can you tell me more about that hospitalization?\n\nClient: It was five days. Voluntary. I was having panic attacks multiple times a day and I couldn't function. They stabilized me, started the sertraline, and I've been consistent since. My psychiatrist, Dr. Okafor, can confirm.\n\nClinician: That shows real initiative in managing your health. How would you describe your relationship with Lucia?\n\nClient: She's my world. I coach her soccer team on Saturdays. We cook together — she loves making arepas with me. I read to her every night. I'm not perfect, but I'm present.",
            'notes' => 'Court-ordered custody evaluation. Client presents as emotionally regulated, insightful, and bonded with child. History of brief voluntary psychiatric hospitalization (2024) — stabilized on sertraline 100mg with good adherence. No current SI/HI. Collateral from Dr. Okafor and school will strengthen assessment. Child-centered narrative consistent throughout. Father evaluation scheduled separately.',
        ]);

        Report::create([
            'session_id' => $s2->id,
            'report_type' => 'psychological_evaluation',
            'title' => 'Court-Ordered Psychological Evaluation — Vasquez, Maria E.',
            'status' => 'signed',
            'summary' => 'Ms. Vasquez is a 34-year-old Hispanic female evaluated pursuant to court order in connection with custody proceedings (Case No. 2026-FC-0891). She presents as psychologically stable, medication-compliant, and actively engaged in her daughter\'s care. Prior psychiatric history includes a brief voluntary hospitalization in 2024, with sustained recovery since.',
            'clinical_impressions' => "Ms. Vasquez demonstrates psychological stability, consistent medication adherence, and active therapeutic engagement. Her narrative is child-centered, and she describes age-appropriate parenting strategies, consistent routines, and emotional attunement to her daughter's adjustment difficulties.\n\nThe 2024 hospitalization, while notable, was voluntary, brief, and resulted in effective treatment that has been maintained for over 18 months. There are no current indicators of acute psychiatric disturbance. Her insight into her mental health journey is a significant protective factor.\n\nLucia's behavioral changes at school (increased withdrawal) are consistent with normal adjustment to parental separation and warrant monitoring but do not indicate inadequate parenting.",
            'recommendations' => "1. Ms. Vasquez appears psychologically fit to maintain primary custodial responsibilities\n2. Continued psychiatric medication management with Dr. Okafor\n3. Continued individual therapy\n4. Recommend family therapy to support Lucia's adjustment\n5. Collateral interviews with Dr. Okafor and Lucia's school counselor recommended to supplement this evaluation\n6. Separate evaluation of father recommended before final custody determination",
            'sections' => [
                ['heading' => 'Identifying Information', 'content' => 'Maria Elena Vasquez, 34-year-old Hispanic female. Separated, one child (Lucia, age 7). Employed as medical billing specialist. Court-ordered evaluation per Case No. 2026-FC-0891.'],
                ['heading' => 'Purpose of Evaluation', 'content' => 'This evaluation was ordered by the Honorable Judge Patricia Kim to assess Ms. Vasquez\'s psychological fitness for primary custody of her minor child. Client was informed of the limits of confidentiality and the evaluative nature of this session.'],
                ['heading' => 'Psychiatric History', 'content' => 'Voluntary hospitalization (5 days, March 2024) for acute panic disorder during marital crisis. Stabilized on sertraline 100mg daily. No subsequent hospitalizations. Current treatment: sertraline 100mg daily (Dr. Okafor, psychiatrist) and weekly individual therapy.'],
                ['heading' => 'Mental Status Examination', 'content' => 'Appearance: Neatly dressed, appropriate affect. Behavior: Cooperative, open, appropriate emotional range. Speech: Normal. Mood: "Good — focused." Affect: Warm, congruent, full range. Thought Process: Organized, goal-directed. Thought Content: Child-centered, no delusions or obsessions. No SI/HI. Cognition: Intact. Insight: Excellent. Judgment: Good.'],
                ['heading' => 'Parenting Assessment', 'content' => 'Ms. Vasquez describes consistent daily routines (bedtime, meals, school preparation), active involvement in extracurricular activities (soccer coaching), cultural engagement (cooking traditional foods together), and nightly reading. She demonstrates awareness of Lucia\'s emotional needs and adjustment difficulties.'],
                ['heading' => 'Psychometric Results', 'content' => 'PHQ-9: 4 (Minimal Depression). GAD-7: 6 (Mild Anxiety). PSI-4: Within normal limits across all subscales. MMPI-2-RF: Valid profile, no clinical elevations.'],
            ],
            'diagnoses' => [
                ['code' => 'F41.0', 'label' => 'Panic Disorder (in remission)', 'primary' => true],
                ['code' => 'Z63.5', 'label' => 'Disruption of Family by Separation', 'primary' => false],
            ],
            'risk_level' => 1,
            'risk_factors' => 'History of psychiatric hospitalization (mitigated by sustained treatment adherence)',
            'signed_by' => 'Dr. Sarah Mitchell, Psy.D.',
            'signed_at' => '2026-02-13 09:15:00',
        ]);

        // Session 3 — Follow-up (completed, report in draft)
        $s3 = Session::create([
            'client_name' => 'Terrence D. Okonkwo',
            'client_id_code' => 'TDO-2026-0038',
            'session_date' => '2026-02-14',
            'duration_minutes' => 50,
            'session_type' => 'follow_up',
            'clinician' => 'Dr. Sarah Mitchell',
            'status' => 'completed',
            'transcript' => "Clinician: Terrence, good to see you again. How has the past two weeks been?\n\nClient: Better, actually. The breathing exercises are helping more than I expected. I had a presentation on Tuesday — normally I'd be in the bathroom beforehand, but I did the 4-7-8 technique in my car and walked in.\n\nClinician: That's excellent progress. How did the presentation go?\n\nClient: Not perfect. I lost my train of thought once and had to check my notes. But nobody said anything, and my manager sent a \"good job\" email after. So maybe it wasn't as bad as it felt.\n\nClinician: That gap between how it felt and how others perceived it — that's important to notice. Last session we talked about your tendency to catastrophize performance situations. What did your internal voice say during that pause?\n\nClient: \"Everyone knows you're faking it.\" Same old tape.\n\nClinician: And what did you do with that thought?\n\nClient: I noticed it. I didn't argue with it, I just... looked at my notes and kept going. Like you said — the thought can be there without me following it.\n\nClinician: That's defusion in action. You're building that skill. How about the social situations outside work?\n\nClient: Still hard. I skipped a friend's birthday dinner last weekend. I felt bad about it. But I did go to the gym three times, which is new. Being around people without having to talk is easier.\n\nClinician: The gym is a great step. Being in a social space without performance pressure — that's expanding your comfort zone. Let's talk about the birthday dinner. What was the thought process?",
            'notes' => 'Fourth session. Social anxiety disorder — making progress with ACT-based defusion techniques. Workplace presentation success is significant — first time using coping skills in vivo. Still avoiding purely social situations. Gym attendance is a positive behavioral activation step. Continue ACT framework. Consider graduated exposure hierarchy for social events.',
        ]);

        Report::create([
            'session_id' => $s3->id,
            'report_type' => 'progress_note',
            'title' => 'Progress Note — Session 4 — Okonkwo, Terrence D.',
            'status' => 'draft',
            'summary' => 'Client reports meaningful improvement in workplace anxiety management. Successfully used breathing techniques before a presentation for the first time. Defusion skills emerging — able to notice catastrophizing thoughts without engaging. Social avoidance persists outside work contexts. Behavioral activation via gym attendance is a positive step.',
            'clinical_impressions' => "Mr. Okonkwo continues to make measurable progress in managing social anxiety symptoms, particularly in occupational settings. The successful application of coping skills during a real-world presentation represents a significant milestone. His ability to describe the cognitive process (noticing the thought, choosing not to engage, returning to the task) suggests genuine integration of ACT principles rather than mere intellectual understanding.\n\nSocial avoidance in non-occupational settings remains the primary treatment target. The gym attendance represents a promising intermediate step — exposure to social environments without performance demands.",
            'recommendations' => "1. Continue weekly sessions with ACT framework\n2. Introduce graduated exposure hierarchy for social events\n3. Build on gym success — consider group fitness class as next step\n4. Continue breathing and defusion techniques\n5. Revisit LSAS at session 6 for progress measurement",
            'sections' => [
                ['heading' => 'Session Summary', 'content' => 'Fourth individual therapy session. Client arrived on time, engaged, and reported improvement since last session.'],
                ['heading' => 'Key Developments', 'content' => '1. Successfully used 4-7-8 breathing before workplace presentation. 2. Demonstrated cognitive defusion during performance (noticed imposter thought without following it). 3. Gym attendance 3x/week (new behavior). 4. Avoided friend\'s birthday dinner (ongoing social avoidance).'],
                ['heading' => 'Treatment Approach', 'content' => 'ACT-based therapy. Reviewed defusion experience in detail. Explored approach vs. avoidance patterns. Validated gym attendance as graded exposure.'],
            ],
            'diagnoses' => [
                ['code' => 'F40.10', 'label' => 'Social Anxiety Disorder', 'primary' => true],
            ],
            'risk_level' => 1,
            'risk_factors' => 'Social isolation risk if avoidance patterns persist',
            'signed_by' => null,
            'signed_at' => null,
        ]);

        // Session 4 — Crisis session (processing, report generating)
        $s4 = Session::create([
            'client_name' => 'Danielle K. Morrison',
            'client_id_code' => 'DKM-2026-0045',
            'session_date' => '2026-02-15',
            'duration_minutes' => 75,
            'session_type' => 'crisis',
            'clinician' => 'Dr. Sarah Mitchell',
            'status' => 'processing',
            'transcript' => "Clinician: Danielle, thank you for calling in today. Your message said it was urgent. Can you tell me what's happening?\n\nClient: [pause] I relapsed. Last night. I'd been clean for eight months and... I don't even know how it happened. I was at my sister's house for dinner and she had wine out and I just... I had one glass. And then I drove to the liquor store.\n\nClinician: First, I want you to know that reaching out right now is the right thing to do. You're safe, you're here, and we can work through this. How much did you drink?\n\nClient: Most of a bottle of vodka. I woke up on my bathroom floor this morning. I called in sick to work.\n\nClinician: Are you physically okay? Any injuries?\n\nClient: No. Just the worst hangover of my life and... the shame. God, the shame. Eight months. I was so proud of eight months.\n\nClinician: Eight months is real. Last night doesn't erase eight months — it's one night. Relapse is part of many people's recovery. What matters is what happens next. Are you having any thoughts of hurting yourself?\n\nClient: No. I'm angry at myself, but no. I want to fix this.\n\nClinician: Good. Let's talk about what happened at your sister's house. You said you didn't know how it happened — but let's slow it down. What were you feeling before the first glass?\n\nClient: Lonely. Everyone there was coupled up. My ex was supposed to be there — we broke up three weeks ago and nobody told me he wasn't coming. So I'm sitting there, the only single person, and everyone's being careful around me, which made it worse.\n\nClinician: So the trigger was emotional isolation compounded by an unexpected reminder of the breakup. That's a powerful combination. In your relapse prevention plan, what was your strategy for high-emotion social situations?\n\nClient: Call my sponsor. But I didn't want to ruin the dinner. I told myself I could handle it.\n\nClinician: \"I can handle it\" — we've talked about that thought before. It's the permission thought. It doesn't mean you're weak. It means the addictive part of the brain is sophisticated.",
            'notes' => 'Crisis session — alcohol relapse after 8 months sobriety. Trigger: emotional isolation at family gathering + unexpected absence of ex-partner. Client consumed most of a bottle of vodka. No SI/HI. No injury. Full of shame but motivated to recommit. Relapse prevention plan needs strengthening around social triggers. Contact sponsor today. Consider intensive outpatient if pattern continues. Update risk level.',
        ]);

        Report::create([
            'session_id' => $s4->id,
            'report_type' => 'risk_assessment',
            'title' => 'Risk Assessment — Post-Relapse — Morrison, Danielle K.',
            'status' => 'generating',
            'summary' => 'AI-generated risk assessment in progress following client relapse event...',
            'clinical_impressions' => null,
            'recommendations' => null,
            'sections' => [
                ['heading' => 'Precipitating Event', 'content' => 'Alcohol relapse on 2026-02-14 after 8 months of sobriety. Client consumed approximately 750ml vodka. Trigger: emotional isolation at family gathering, unexpected absence of ex-partner.'],
            ],
            'diagnoses' => [
                ['code' => 'F10.20', 'label' => 'Alcohol Use Disorder, Moderate', 'primary' => true],
                ['code' => 'F33.1', 'label' => 'Major Depressive Disorder, Recurrent, Moderate', 'primary' => false],
            ],
            'risk_level' => 4,
            'risk_factors' => 'Active relapse, recent relationship loss, social isolation, history of substance use disorder',
            'signed_by' => null,
            'signed_at' => null,
        ]);

        // Session 5 — Recent draft (no report yet)
        $s5 = Session::create([
            'client_name' => 'Robert A. Chen',
            'client_id_code' => 'RAC-2026-0039',
            'session_date' => '2026-02-17',
            'duration_minutes' => 60,
            'session_type' => 'initial_eval',
            'clinician' => 'Dr. Sarah Mitchell',
            'status' => 'draft',
            'transcript' => null,
            'notes' => 'Scheduled initial evaluation. Client referred by primary care physician for persistent low mood and anhedonia following retirement. 62-year-old former engineer. Wife reports personality change over past 6 months. Pre-session questionnaires sent.',
        ]);

        // Session 6 — Another completed follow-up with treatment plan
        $s6 = Session::create([
            'client_name' => 'Aisha M. Thompson',
            'client_id_code' => 'AMT-2026-0036',
            'session_date' => '2026-02-08',
            'duration_minutes' => 50,
            'session_type' => 'follow_up',
            'clinician' => 'Dr. Sarah Mitchell',
            'status' => 'completed',
            'transcript' => "Clinician: Aisha, before we start, I want to review the treatment plan we discussed last session. You mentioned wanting to set some concrete goals.\n\nClient: Yes. I've been thinking about it. The EMDR sessions are helping — I had my first full week without a nightmare since... I can't remember when. But I'm still hypervigilant. Every time a door slams at work, my whole body tenses up.\n\nClinician: The nightmare reduction is significant progress. The hypervigilance often takes longer to resolve because it's a deeper nervous system pattern. How are you managing at work overall?\n\nClient: I moved to a desk away from the door. That helped. And I told my manager — not everything, just that I startle easily and loud noises are hard. She was understanding.\n\nClinician: Self-advocacy is a really important skill. You're creating an environment that supports your healing. What about outside work?\n\nClient: I started the yoga class you suggested. The first class I almost left because the room was dark and there were people behind me. But I stayed. The second class was easier.\n\nClinician: You stayed even though it was uncomfortable. That's brave, Aisha. What made you stay?\n\nClient: I kept telling myself: I'm safe, this is now, not then. Your voice was in my head honestly. And... I want my life back. I'm tired of my trauma running the show.",
            'notes' => 'Session 8. PTSD treatment — EMDR processing ongoing. Significant milestone: first nightmare-free week. Hypervigilance persists but client developing compensatory strategies. Workplace self-advocacy. Yoga class as somatic regulation — tolerated despite initial distress. Client shows strong treatment motivation. Continue EMDR targeting workplace triggers next.',
        ]);

        Report::create([
            'session_id' => $s6->id,
            'report_type' => 'treatment_plan',
            'title' => 'Treatment Plan Update — Thompson, Aisha M.',
            'status' => 'finalized',
            'summary' => 'Updated treatment plan following 8 sessions of EMDR-based trauma therapy. Client demonstrates consistent progress: nightmare cessation, improved workplace functioning, emerging somatic regulation skills. Hypervigilance remains primary target.',
            'clinical_impressions' => "Ms. Thompson has made substantial progress since initiating treatment. The elimination of trauma-related nightmares after the first phase of EMDR processing is consistent with successful desensitization of the primary traumatic memory. Her willingness to engage in increasingly challenging situations (workplace self-advocacy, yoga in triggering environment) demonstrates strong therapeutic alliance and internal motivation.\n\nThe persistent hypervigilance, while expected at this stage, indicates that autonomic nervous system dysregulation has not yet fully resolved. This is the appropriate next treatment target.",
            'recommendations' => "Phase 2 Treatment Goals (next 8-12 sessions):\n1. Continue EMDR processing — target workplace-specific triggers (door slamming, sudden noises)\n2. Introduce somatic experiencing techniques for hypervigilance\n3. Maintain yoga as adjunctive somatic regulation\n4. Graduated exposure: increase tolerance for triggering environmental stimuli\n5. PCL-5 reassessment at session 12\n6. Consider group therapy referral for peer support when ready",
            'sections' => [
                ['heading' => 'Treatment History', 'content' => '8 sessions completed. EMDR protocol initiated at session 3. Three successful processing sessions targeting index trauma.'],
                ['heading' => 'Progress Toward Goals', 'content' => 'Goal 1 (Reduce nightmares): ACHIEVED — first full nightmare-free week. Goal 2 (Improve workplace functioning): IN PROGRESS — desk relocation, manager disclosure, reduced avoidance. Goal 3 (Develop regulation skills): IN PROGRESS — 4-7-8 breathing, yoga initiated, grounding techniques in use.'],
                ['heading' => 'Updated Goals', 'content' => 'Goal 1: Reduce hypervigilance (PCL-5 hyperarousal subscale from 14 to <8). Goal 2: Tolerate triggering stimuli without freeze response. Goal 3: Expand social activities to pre-trauma levels.'],
            ],
            'diagnoses' => [
                ['code' => 'F43.10', 'label' => 'Post-Traumatic Stress Disorder', 'primary' => true],
            ],
            'risk_level' => 2,
            'risk_factors' => 'Hypervigilance affecting daily functioning, avoidance patterns',
            'signed_by' => 'Dr. Sarah Mitchell, Psy.D.',
            'signed_at' => '2026-02-09 16:00:00',
        ]);
    }
}
