FROM ubuntu:24.04

ENV DEBIAN_FRONTEND=noninteractive

RUN apt-get update && \
    apt-get install -y --no-install-recommends socat && \
    rm -rf /var/lib/apt/lists/*

RUN mkdir -p /challenge && \
    if getent passwd 1000 >/dev/null 2>&1; then \
      useradd -m -s /bin/bash ctf; \
    else \
      useradd -m -s /bin/bash -u 1000 ctf; \
    fi

WORKDIR /challenge

COPY chall /challenge/chall
COPY flag.txt /challenge/flag.txt



RUN chown -R root:ctf /challenge && \
    chmod 750 /challenge && \
    chmod 750 /challenge/chall && \
    if [ -f /challenge/flag.txt ]; then chmod 640 /challenge/flag.txt; fi


USER ctf

EXPOSE 7008

ENTRYPOINT ["socat", "tcp-l:7008,reuseaddr,fork", "exec:/challenge/chall,pty,echo=0,raw,iexten=0"]
