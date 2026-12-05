---
name: rental-offer-workflow
description: Use for Balangan rental property submission, review, publication, ownership, and availability changes.
---
# Rental Offer Workflow
- Read docs/BUSINESS_RULES.md and relevant PRD/ERD sections. Do not implement unresolved A01–A06 without approval.
- Admin creates owner accounts; owner identity may have no account. Every listing has owner identity. Enforce role/ownership server-side.
- Every new owner submission and every submitted change to an offer requires admin review and approval, including availability changes in both directions. Hide the offer on submission and throughout pending or revision. Keep approved availability separate from requested. Admin direct only after check and owner permission; log review/permission according to approved schema.
- Public only published AND available, with the same scope for detail and media. Show the WhatsApp link with owner consent under BR07. The additional visibility requirement for contact consent in A04 is provisional. Review is not legal or physical verification.
- Use atomic transitions, validation, policy, stale-state guard. No booking/payment/contracts/chat/AI.
- Test owner isolation, invalid upload, review/revision, hidden pending/rented, admin direct, both availability directions. Use playwright-cli for affected UI, verification-before-completion. No screenshot bundles. Report <=5 lines.
