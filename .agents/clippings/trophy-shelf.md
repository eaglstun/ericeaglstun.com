# Trophy shelf — verified upstream contributions

Standing ledger of open-source work that **actually landed in a repo Eric doesn't
own**. Evergreen, not a dated sweep. The rule here is strict on purpose: a PR
counts as a real trophy only if its content shipped into someone else's
codebase. "Closed," "merged into my own fork," and "merged into my own org" are
tracked separately below so the shelf never inflates.

Covers both of Eric's GitHub accounts: **`eaglstun`** (main / ML-infra) and
**`oo-eric`** (OWNER/OPERATORS / audio side). `pinecone-dot-website` is also his
org — its repos count as own-org, not outside.

Last verified: 2026-07-08 (each row checked against `mergedAt` / the closing
commit, not the closed-PR list).

---

## 🏆 On the shelf — content landed in someone else's repo

- **karpathy/nanochat #793** — _"docs: clarify bf16 works on MPS (Apple Silicon)
  for ~25% memory saving."_ Shows as **closed, not merged** — but that's a
  technicality: **Karpathy cherry-picked the content himself in commit
  `5e43f1e`** (README table note + a one-line comment in `common.py`), then
  closed the PR with thanks. Corroborated on the thread: **@svlandeg** formally
  **APPROVED** the review, and **@mparrett** independently reproduced the claim —
  bf16 vs fp32 at 5000 steps on d6, val_bpb 1.169138 vs 1.168621 (+0.04%, inside
  sampling noise). Your note is in nanochat's README right now.
  (`eaglstun`) <https://github.com/karpathy/nanochat/pull/793>

---

## 🎯 In flight — real outside PRs, not landed yet

Open PRs into repos Eric doesn't own. On deck for the shelf if they merge.

- **facebookresearch/audiocraft #593** (`oo-eric`) — _"Make xformers optional for
  macOS ARM support."_ **OPEN**, **CLA signed**, opened 2026-01-11. A genuine PR
  into Meta's audiocraft — but zero comments and zero reviews as of 2026-07-08,
  ~6 months untouched by maintainers. Legit work, languishing. Might be worth a
  polite bump on the thread. <https://github.com/facebookresearch/audiocraft/pull/593>
- **ollama/ollama #16588** (`eaglstun`) — docs: default seed should be `-1`.
- **ollama/ollama #16432** (`eaglstun`) — clarify error when `llama-server` isn't
  bundled.
- **karpathy/nanochat #792** (`eaglstun`) — make device sync MPS-aware (crash fix
  - correct Mac timing).
- **nikopueringer/CorridorKey #255, #254** (`eaglstun`) — birefnet MPS fp16 fix;
  MLX/Torch `.safetensors` checkpoint collision fix.

---

## 🔧 Merged into your own forks/orgs — bed-making, not outside cred

Real merges, but into repos you control. Kept off the shelf on purpose.

- **eaglstun/finetrainers #1** — "Apple silicon mps." MERGED 2026-07-08 into your
  own fork. (Upstream twin, huggingface/finetrainers #430, was self-withdrawn —
  see below.)
- **eaglstun/CTranslate2 #1** — "Fable/int8 metal." MERGED 2026-07-08 into your
  own fork.
- **oo-eric/audiocraft #1** — "mac compat." MERGED into your own fork. (Upstream
  twin, facebookresearch/audiocraft #593, is still open — see "In flight" above.)
- **pinecone-dot-website/taxonomy-taxi #1** — "Develop." MERGED 2020-06-05.
  **Confirmed: `pinecone-dot-website` is Eric's own org** (Rack & Pinecone), so
  this is own-org, not an outside contribution. Stays off the shelf.

---

## 🚪 Closed without merging — no trophy, no shame

- **huggingface/finetrainers #430** — "Apple silicon mps." **You closed it
  yourself** (actor `eaglstun`, 2026-07-08 15:47 UTC), one minute before merging
  your own fork's #1. No maintainer rejection, no comments — a clean withdrawal,
  work rerouted to your fork. Not a loss; just not upstream.

---

## Note on method

An earlier pass mislabeled #430 and #793 as "merged upstream" by trusting the
closed-PR list instead of checking `mergedAt`. Lesson filed: **closed ≠ merged**,
and a fork/own-org merge ≠ an outside contribution. Verify the closing commit
before anything goes on the shelf.
