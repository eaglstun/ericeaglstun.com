# Anthropic — current role shortlist

> Reviewed 2026-09-08 against Anthropic's live careers page and individual Greenhouse
> postings. Rankings are based on Eric's documented background: 15+ years in
> TypeScript/React/Node, developer-product work, deep daily agent-tool use, and recent
> open-source ML systems/performance work on Metal and MPS.
>
> This is a fit analysis, not a claim that every qualification is met. Verify each live
> posting before preparing an application.

## Short answer

Eric needs to remain based in Boise and can travel to San Francisco up to 25% of the
time. Under that constraint, the strongest explicitly remote-friendly permanent role is
**AI Engineer, GTM Claudification**. It also matches Eric's own description of his ML
work: orchestration and judgment, tooling around agent work, and evaluating whether the
result is correct rather than personally authoring GPU kernels.

**Staff Software Engineer, Claude Code** remains the strongest match to Eric's established
professional background, but its posting is office-listed rather than remote-friendly.
The **ML Systems & Reinforcement Learning Fellows Program** matches the subject matter of
his recent projects, but any application must describe his orchestration/evaluation role
precisely and not imply hands-on kernel authorship.

## Tier 1 — compatible with the stated location

| Rank | Role                                                                                                                         | Why it fits                                                                                                                                                                                                          | Material gap / constraint                                                                                                                                          | Compensation                            |
| ---: | ---------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------ | --------------------------------------- |
|    1 | [AI Engineer, GTM Claudification](https://job-boards.greenhouse.io/anthropic/jobs/5390966008)                                | TypeScript/Python, agent systems, MCP servers, skills, human approval gates, evals, and shared agent repositories closely resemble Eric's current work. Explicitly remote-friendly with travel.                      | Needs strong evidence of production LLM systems, eval operations, SQL, and work with revenue teams—not only sophisticated personal tooling.                        | $320k–$405k                             |
|    2 | [Anthropic Fellows Program, ML Systems & Reinforcement Learning](https://job-boards.greenhouse.io/anthropic/jobs/5183051008) | The posting names accelerator backends and welcomes engineers transitioning into empirical AI research. Eric's planning, tooling, validation, and evaluation work is relevant. Explicitly remote-friendly in the US. | Four months full-time; requires strong hands-on engineering evidence and a research proposal. Do not present agent-authored kernels as Eric's personal authorship. | $3,850/week + benefits; compute funding |
|    3 | [Research Engineer, Model Evaluations](https://job-boards.greenhouse.io/anthropic/jobs/5198255008)                           | Remote-friendly; values eval design, reliable infrastructure, visual explanation, agent behavior, and clear technical communication.                                                                                 | Strong production Python, distributed eval infrastructure, statistics, and live-training support need better evidence.                                             | $500k–$850k                             |

## Tier 2 — strongest skill matches, remote eligibility unconfirmed

| Rank | Role                                                                                                           | Why it fits                                                                                                                                                                            | Gating issue                                                                                                                                                  |
| ---: | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------- |
|    1 | [Staff Software Engineer, Claude Code](https://job-boards.greenhouse.io/anthropic/jobs/5383610008)             | React, TypeScript, full-stack product work, developer tools, agentic workflows, security awareness, and 6+ years are all explicit. This is the broadest match to Eric's actual career. | Not labeled remote-friendly. Verify that Anthropic permits Boise as the work address with 25% attendance in SF; also prove Staff-level impact through others. |
|    2 | [Performance Engineer, Inference Systems](https://job-boards.greenhouse.io/anthropic/jobs/5224564008)          | Eric's orchestration, validation, regression-detection, and cross-backend reasoning are more relevant here than to kernel authoring.                                                   | Not labeled remote-friendly; the role still requires hands-on production performance engineering, fleet telemetry, Python, and data analysis.                 |
|    3 | [Staff+ Software Engineer, Developer Experience](https://job-boards.greenhouse.io/anthropic/jobs/5398218008)   | Fifteen years of React/TypeScript/full-stack work, product sensibility, docs, SDK ergonomics, and making complex systems legible are a solid base.                                     | Not remote-friendly and explicitly prefers NY or Bay Area; also requires clear Staff-level cross-org leadership.                                              |
|    4 | [Model Performance Software Engineer, Claude Code](https://job-boards.greenhouse.io/anthropic/jobs/5098025008) | Power use of coding agents, Python/TypeScript, correctness, research/product bridging, and open-ended technical ownership all fit.                                                     | Not remote-friendly; despite the title, this is primarily Staff-level eval and research infrastructure at scale.                                              |

The first two remote-compatible roles and the Staff Claude Code role are captured as
active private leads in `records/opportunities/`. The general Performance Engineer role
is retained there as a closed mismatch for an honest history.

## Conditional alternate lanes

- [Technical Specialist, Claude Code](https://job-boards.greenhouse.io/anthropic/jobs/5197597008)
  is a real fit only if Eric wants a highly customer-facing role built around workshops,
  live demos, enablement, and frequent travel. Builder credibility is strong; formal
  solutions-architecture, enterprise-pilot, and public-speaking history needs proof.
- [Research Engineer, Knowledge Team](https://job-boards.greenhouse.io/anthropic/jobs/4017331008)
  is remote-friendly and overlaps agentic search, RAG, information architecture, and
  product prototyping. It asks for substantial Python and ML research experience, which
  makes it a longer shot than the Fellows route.
- [Staff+ Site Reliability Engineer, Safeguards ML Infra](https://job-boards.greenhouse.io/anthropic/jobs/5416709008)
  is remote-friendly and values automation, provenance, verification, and operational
  rigor. It only becomes compelling if Eric has deep production on-call, launch-captain,
  cloud rollout, and incident-response evidence not present in the current portfolio.

## Roles whose titles overstate the fit

- **Performance Engineer / Performance Engineer, GPU** — Eric's projects involve these
  domains, but he has explicitly described his contribution as orchestration, tooling,
  and correctness evaluation rather than hands-on kernel authorship. These roles ask for
  personal low-level performance work; the GPU variant additionally expects deep
  CUDA/Triton/CUTLASS, tensor-core, NCCL, and multi-node experience.
- **Staff+ Software Engineer, Platform Portability** — this means multi-cloud IAM,
  networking, Kubernetes, and marketplace delivery, not accelerator-backend portability.
- **Staff+ Software Engineer, Product Sandboxing** — Claude Code permission research is
  relevant context, but the role asks for production distributed systems, containers,
  cloud infrastructure, and systems-language depth.
- **Red Team Engineer, Safeguards** — requires professional penetration testing or red
  teaming, LLM jailbreaking, security tooling, novel attack discovery, and a public body
  of CVEs/disclosures.
- **Head of Vulnerability Disclosure & Security Community** — the old June shortlist
  overranked the vulnerability-disclosure lane. This current head role requires direct
  CVD/CNA/PSIRT operation, multi-party embargoed disclosures, conference presence, and
  established security-community relationships.

## The three decisions that change the ranking

1. **Remote classification:** Eric can meet a 25% San Francisco attendance requirement,
   but must remain based in Boise. For roles not labeled remote-friendly, confirm that
   arrangement before investing in a full application.
2. **Career shape:** A permanent agent-engineering role, a performance-engineering pivot, and
   a four-month research fellowship are three genuinely different bets.
3. **Role posture:** Claude Code and performance roles are builder-heavy; Technical
   Specialist is customer-facing; Fellows is research-output-heavy.

## Application thesis by lane

- **Claude Code:** “I have spent fifteen years making tangled developer-facing systems
  usable, and I now use agentic coding systems deeply enough to see both their power and
  their failure modes.”
- **Agent/evaluation engineering:** “I plan complex agent-driven ML work, build the
  tooling and constraints around it, and evaluate the output rigorously rather than
  confusing generated implementation with my own authorship.”
- **Fellows:** “My recent open-source work already looks like the program's example
  project; the next step is turning that engineering pattern into an empirical research
  question with a public result.”

## Source board

- [Anthropic careers — all current jobs](https://www.anthropic.com/careers/jobs)
